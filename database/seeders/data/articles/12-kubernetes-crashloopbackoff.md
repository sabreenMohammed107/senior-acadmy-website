---
slug: kubernetes-crashloopbackoff
kind: lesson
tag: Kubernetes
icon: refresh
title: حل مشكلة CrashLoopBackOff في Kubernetes خطوة بخطوة
seo_title: حل CrashLoopBackOff في Kubernetes
excerpt: الـ pod بيقع ويقوم؟ خطوات ثابتة تعرف بيها السبب: exit codes و OOMKilled و probes وإعدادات ناقصة، مع الأمر المناسب لكل حالة.
published_at: 2026-12-13
---
`CrashLoopBackOff` مش اسم المشكلة، ده عَرَض. معناه إن الـ container بيشتغل ويقع، و Kubernetes بيعيد تشغيله، وبيستنى وقت أطول بين كل محاولة والتانية لحد 5 دقايق. السبب الحقيقي جوه الـ container، وهنوصله بأربع أوامر.

## طريق التشخيص

![خطوات تشخيص CrashLoopBackOff من get pods حتى الحل](/assets/blog/diagrams/kubernetes-crashloopbackoff.webp)

```bash
kubectl get pods
kubectl describe pod POD_NAME
kubectl logs POD_NAME --previous
kubectl get events --sort-by=.lastTimestamp
```

أهم كلمة هنا هي `--previous`. من غيرها هتشوف لوج الـ container الجديد اللي لسه بيبدأ، مش اللي وقع.

## اقرا الـ exit code

في ناتج `describe` دوّر على `Last State: Terminated`:

| Exit code | معناه غالبًا | دوّر على |
|---|---|---|
| 0 | الـ process خلص بنجاح | أمر بيخلص بدل ما يفضل شغال |
| 1 | خطأ من التطبيق نفسه | اللوج، وإعداد أو متغير ناقص |
| 126 | الأمر موجود ومش قابل للتنفيذ | صلاحيات الملف |
| 127 | الأمر مش موجود | غلطة في command أو image |
| 137 | اتقتل بـ SIGKILL | غالبًا OOMKilled أو liveness |
| 139 | Segmentation fault | مكتبة أو معمارية مختلفة |
| 143 | اتطلب منه يقفل SIGTERM | إيقاف طبيعي أو liveness |

## السبب 1: إعداد أو secret ناقص

الأشهر على الإطلاق. التطبيق بيدور على `DATABASE_URL` ومش لاقيه فيقفل.

```bash
kubectl get deploy web -o yaml | grep -A15 "env"
kubectl get configmap,secret
```

لو الـ ConfigMap نفسه مش موجود، الحالة بتبقى `CreateContainerConfigError` مش CrashLoop. دي معلومة بتوفر عليك وقت.

## السبب 2: الذاكرة مش كفاية (OOMKilled)

```text
Last State:  Terminated
  Reason:    OOMKilled
  Exit Code: 137
```

```bash
kubectl top pod POD_NAME --containers
```

زوّد الـ limit لو الاستهلاك طبيعي. لو الذاكرة بتزيد مع الوقت من غير ما تقف، ده memory leak، وتكبير الرقم هيأجل المشكلة بس.

## السبب 3: liveness probe مستعجل

التطبيق محتاج 40 ثانية يبدأ، والـ probe بيفحص بعد 10. النتيجة إن Kubernetes بيقتله قبل ما يقوم، وتتكرر الدايرة. هتلاقي في الـ Events كلمة `Liveness probe failed`.

```yaml
startupProbe:
  httpGet:
    path: /healthz
    port: 8080
  periodSeconds: 5
  failureThreshold: 30     # up to 150 seconds to start
livenessProbe:
  httpGet:
    path: /healthz
    port: 8080
  periodSeconds: 10
```

الـ `startupProbe` بيوقف الباقي لحد ما التطبيق يبدأ. الفرق بين الأنواع في [مقال الـ probes](/blog/k8s-probes).

## السبب 4: الأمر بيخلص

لو شغّلت image زي `ubuntu` من غير أمر مستمر، هتقفل بـ exit code 0 و Kubernetes هيعيدها. الـ Deployment معمول لحاجة شغالة طول الوقت. لو المهمة بتخلص، استخدم `Job` أو `CronJob`.

## السبب 5: صلاحيات أو volume

رسالة زي `Permission denied` على فولدر الـ volume، لأن الـ container شغال بـ user مش root:

```yaml
securityContext:
  runAsNonRoot: true
  runAsUser: 1000
  fsGroup: 1000
```

الـ `fsGroup` بيخلي الـ volume مكتوب للجروب ده.

## مش لاقي لوج خالص؟

افتح container تشخيص جنب الأصلي، أو شغّل نسخة بأمر مختلف:

```bash
kubectl debug -it POD_NAME --image=busybox --target=web
kubectl debug POD_NAME -it --copy-to=debug-pod --container=web -- sh
```

التاني بيعمل نسخة من الـ pod بتفتح shell بدل التطبيق، فتقدر تشوف الملفات والمتغيرات بنفسك.

## وقت العطل في production

> المستخدم الأول. لو المشكلة بدأت بعد تحديث، ارجع فورًا بـ `kubectl rollout undo deployment/web` وبعدها حقق براحتك.

وبعد الحل، امنع التكرار: readiness probe سليم بيخلي النسخة المكسورة ما تستقبلش traffic، و [alert](/blog/prometheus-grafana-tutorial) على عدد الـ restarts بيعرّفك قبل العميل.

## أسئلة شائعة

### الفرق بين CrashLoopBackOff و ImagePullBackOff؟

الأول: الـ image نزلت والتطبيق بيقع. التاني: الـ image نفسها ما نزلتش، بسبب اسم غلط أو registry محتاج صلاحية.

### مسح الـ pod بيحل المشكلة؟

نادرًا. هيتعمل pod جديد بنفس الإعدادات وهيقع زيه. امسحه بس بعد ما تعرف السبب.
