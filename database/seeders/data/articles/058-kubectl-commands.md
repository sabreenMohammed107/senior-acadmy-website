---
slug: kubectl-commands
kind: lesson
tag: Kubernetes
icon: wheel
title: أهم أوامر kubectl: ورقة مرجعية للشغل اليومي
seo_title: أوامر kubectl: cheat sheet بالعربي
excerpt: أوامر العرض والتشخيص والتعديل اللي هتستخدمها كل يوم، مع اختصارات، وإزاي ما تنفذش على production بالغلط.
published_at: 2025-04-20
---
`kubectl` فيه عشرات الأوامر، بس 90% من شغلك هيبقى بحوالي عشرين. دول هم، مقسمين على حسب إنت بتعمل إيه.

## أنا فين؟

أهم سؤال قبل أي أمر:

```bash
kubectl config current-context
kubectl config get-contexts
kubectl config use-context staging
kubectl config set-context --current --namespace=shop
```

> معظم الكوارث بتبدأ بأمر صح على الـ cluster الغلط. خلي الـ prompt يكتب اسم الـ context، وأداة `kube-ps1` بتعمل ده.

## شوف

```bash
kubectl get pods -A
kubectl get pods -o wide -l app=api
kubectl get deploy,svc,ingress
kubectl get pod api-x -o yaml
kubectl get events --sort-by=.lastTimestamp
kubectl top pods --sort-by=memory
```

`-l` بيفلتر بالـ label، و `-A` كل الـ namespaces، و `-w` بيتابع التغييرات.

## شخّص

```bash
kubectl describe pod api-x              # read Events first
kubectl logs api-x --previous           # the crashed container
kubectl logs -f -l app=api --tail=50
kubectl exec -it api-x -- sh
kubectl port-forward svc/api 8080:80
kubectl debug -it api-x --image=busybox:1.36 --target=api
```

الأخير للـ images اللي مفيهاش shell أصلًا: بيضيف container مؤقت جنب التطبيق.

## غيّر

```bash
kubectl apply -f k8s/
kubectl diff -f k8s/                    # what will change
kubectl scale deploy/api --replicas=5
kubectl set image deploy/api api=my-api:1.4.1
kubectl rollout status deploy/api
kubectl rollout undo deploy/api
kubectl rollout restart deploy/api
```

`rollout restart` بيعيد تشغيل الـ pods واحدة واحدة من غير توقف، وبيفيد لما تغيّر ConfigMap.

التعديل المباشر بينفع وقت الأزمة، بس لازم يرجع للملفات في Git، وإلا هيتمسح مع أول `apply`.

## اعمل ملفات بسرعة

بدل ما تكتب YAML من الصفر:

```bash
kubectl create deploy api --image=my-api:1.4.0 --dry-run=client -o yaml > deploy.yaml
kubectl explain deployment.spec.strategy
```

## مقارنة سريعة

| عايز | الأمر |
|---|---|
| ليه الـ pod مش شغالة | `kubectl describe pod` |
| التطبيق بيقول إيه | `kubectl logs` |
| أقدر أعمل كذا؟ | `kubectl auth can-i delete pods` |
| كل الأنواع واختصاراتها | `kubectl api-resources` |
| أسماء بس للـ scripts | `kubectl get pods -o name` |

## وفّر وقتك

```bash
source <(kubectl completion bash)
alias k=kubectl
complete -o default -F __start_kubectl k
```

وجرّب `k9s`، واجهة في الـ terminal بتخلي التنقل بين الـ pods واللوج أسرع بكتير.

لو داخل على امتحان، السرعة في الأوامر دي نص الدرجة. شوف [دليل امتحان CKA](/blog/cka-exam-guide).
