---
slug: imagepullbackoff
kind: lesson
tag: Kubernetes
icon: wheel
title: حل مشكلة ImagePullBackOff و ErrImagePull في Kubernetes
seo_title: حل ImagePullBackOff في Kubernetes
excerpt: اقرا الرسالة في الـ Events وخد الحل على طول: اسم غلط، أو registry خاص من غير secret، أو معمارية مختلفة.
published_at: 2026-01-03
---
معناها إن الـ node حاول يسحب الـ image وفشل، وبيستنى شوية قبل ما يجرب تاني، وكل مرة الاستنى بيطول. `ErrImagePull` هي أول فشل، و `ImagePullBackOff` هي الاستنى بعده.

## اقرا السبب

```bash
kubectl describe pod api-x | tail -20
```

| الرسالة | السبب |
|---|---|
| `manifest unknown` أو `not found` | الـ tag مش موجود |
| `repository does not exist or may require docker login` | الاسم غلط أو الـ registry خاص |
| `401 Unauthorized` أو `denied` | بيانات الدخول ناقصة أو غلط |
| `no match for platform` | الـ image لمعالج مختلف |
| `toomanyrequests` | عدّيت حد Docker Hub |
| `i/o timeout` أو `no such host` | الـ node مش واصل للـ registry |

## الاسم أو الـ tag غلط

اتأكد من جهازك:

```bash
docker manifest inspect ghcr.io/org/api:1.4.0
```

وغلطة بتحصل كتير: الـ deploy بيشتغل قبل ما الـ CI يخلص رفع الـ image.

## registry خاص

اعمل secret في **نفس الـ namespace**:

```bash
kubectl create secret docker-registry regcred \
  --docker-server=ghcr.io \
  --docker-username=my-bot \
  --docker-password="$TOKEN" \
  -n shop
```

واربطه بالـ pod:

```yaml
spec:
  imagePullSecrets:
    - name: regcred
  containers:
    - name: api
      image: ghcr.io/org/api:1.4.0
```

أو للـ namespace كله، عشان ما تكررش:

```bash
kubectl patch serviceaccount default -n shop \
  -p '{"imagePullSecrets":[{"name":"regcred"}]}'
```

## على EKS مع ECR

مش محتاج secret. الـ node نفسها محتاجة الـ policy اللي اسمها `AmazonEC2ContainerRegistryReadOnly`. ولو الـ ECR في حساب تاني، لازم policy على الـ repository تسمح لحسابك.

وبيانات ECR بتنتهي بعد 12 ساعة، فلو عملت secret بإيدك هيشتغل النهارده ويقع بكرة. دي مشكلة مشهورة في الـ clusters اللي بره AWS.

## معمارية مختلفة

بنيت على Mac بمعالج Apple والـ nodes عادية:

```bash
docker buildx build --platform linux/amd64,linux/arm64 -t ghcr.io/org/api:1.4.0 --push .
```

## شغالة محليًا على kind أو minikube؟

الـ cluster مش شايف الـ images اللي على جهازك:

```bash
kind load docker-image my-api:dev --name lab
```

وخلي `imagePullPolicy: IfNotPresent`. لو الـ tag هو `latest`، الافتراضي `Always` وهيحاول يسحب من الإنترنت حتى لو موجودة.

## صلّحت والـ pod لسه واقفة

امسحها والـ Deployment هيعمل واحدة جديدة تجرب فورًا، بدل ما تستنى الدقايق الباقية: `kubectl delete pod api-x`.

لو الـ image اتسحبت بس الـ container بيقع بعدها، دي مشكلة تانية: [CrashLoopBackOff](/blog/kubernetes-crashloopbackoff).
