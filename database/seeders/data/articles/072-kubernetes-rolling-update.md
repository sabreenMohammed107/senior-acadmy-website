---
slug: kubernetes-rolling-update
kind: lesson
tag: Kubernetes
icon: wheel
title: Rolling update من غير توقف في Kubernetes وإزاي ترجع في ثواني
seo_title: شرح rolling update و rollback في Kubernetes
excerpt: ليه المستخدمين بيشوفوا 502 وقت التحديث مع إنه rolling، والأربع إعدادات اللي بتحلها، وأوامر الـ rollback.
published_at: 2025-10-08
---
Kubernetes بيحدّث الـ pods واحدة واحدة افتراضيًا. بس ناس كتير بتشوف 502 لثواني مع كل deploy برضه. السبب إن "rolling" لوحدها مش كفاية، محتاج أربع حاجات.

## 1. readiness probe

من غيرها، Kubernetes بيبعت طلبات للـ pod الجديدة أول ما الـ process تبدأ، حتى لو التطبيق لسه بيحمّل:

```yaml
readinessProbe:
  httpGet:
    path: /ready
    port: 8000
  periodSeconds: 5
  failureThreshold: 3
```

وكمان هي اللي بتوقف التحديث لو النسخة الجديدة مكسورة. التفاصيل في [شرح الـ probes](/blog/k8s-probes).

## 2. ما تقللش عن العدد المطلوب

```yaml
spec:
  replicas: 4
  minReadySeconds: 10
  progressDeadlineSeconds: 300
  strategy:
    rollingUpdate:
      maxSurge: 1
      maxUnavailable: 0
```

- `maxSurge: 1`: زوّد واحدة فوق العدد.
- `maxUnavailable: 0`: ما تقفلش قديمة غير لما الجديدة تبقى جاهزة.
- `minReadySeconds`: تفضل سليمة 10 ثواني قبل ما نكمل.

## 3. القفل الهادي

لما pod تتقفل، بيحصل حاجتين في نفس الوقت: التطبيق بياخد `SIGTERM`، والـ Service بتشيله من القايمة. التانية بتاخد لحظات، وفيهم طلبات لسه بتوصل لتطبيق بيقفل. الحل تأخير بسيط:

```yaml
lifecycle:
  preStop:
    exec:
      command: ["sleep", "10"]
```

## 4. التطبيق يحترم SIGTERM

يبطل ياخد طلبات جديدة، ويخلص اللي في إيده، ويقفل. معظم الـ frameworks بتعمل ده، **بشرط** إن الإشارة توصلها. لو كاتب `CMD` من غير أقواس مش هتوصل. شوف [CMD و ENTRYPOINT](/blog/dockerfile-cmd-vs-entrypoint).

ولو عندك طلبات طويلة، زوّد `terminationGracePeriodSeconds` عن 30.

## حدّث وراقب

```bash
kubectl set image deploy/api api=my-api:1.5.0
kubectl rollout status deploy/api --timeout=5m
```

الأمر التاني بيرجع فشل لو التحديث وقف، فحطه في الـ pipeline.

## ارجع

```bash
kubectl rollout history deploy/api
kubectl rollout undo deploy/api
kubectl rollout undo deploy/api --to-revision=3
```

Kubernetes بيحتفظ بآخر 10 نسخ افتراضيًا. ولو شغال GitOps، الرجوع الصح هو `git revert`، لأن الأداة هترجّع اللي في Git لو عملتها بإيدك.

## الداتابيز مش بترجع

`rollout undo` بيرجّع الكود بس. لو النسخة الجديدة مسحت عمود، القديمة هتقع. عشان كده أي تغيير في الداتابيز لازم يشتغل مع النسختين. التفاصيل في [database migrations في CI/CD](/blog/database-migrations-ci-cd).

## الصيانة على الـ nodes

التحديث مش السبب الوحيد لقفل الـ pods. لما حد يعمل `kubectl drain`، ممكن كل نسخك تقف مع بعض لو على نفس الـ node. احميها:

```yaml
apiVersion: policy/v1
kind: PodDisruptionBudget
metadata:
  name: api
spec:
  minAvailable: 2
  selector:
    matchLabels: { app: api }
```
