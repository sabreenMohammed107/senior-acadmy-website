---
slug: kubernetes-pod-pending
kind: lesson
tag: Kubernetes
icon: wheel
title: الـ pod واقفة Pending؟ الأسباب الحقيقية وحل كل واحد
seo_title: حل مشكلة pod Pending في Kubernetes
excerpt: يعني إيه Insufficient cpu و untolerated taint و unbound PersistentVolumeClaims، وإزاي تحل كل رسالة.
published_at: 2026-01-26
---
`Pending` معناها إن الـ pod اتقبلت بس مفيش node مناسبة ليها. يعني الـ container لسه ما بدأش أصلًا، فـ `kubectl logs` مش هيفيدك. اللي هيفيدك هو الـ Events:

```bash
kubectl describe pod api-x | sed -n '/Events/,$p'
```

الرسالة بتعد الـ nodes واحدة واحدة وتقولك كل واحدة رفضت ليه.

## Insufficient cpu أو memory

المحجوز على الـ nodes مش سايب مكان. شوف:

```bash
kubectl describe nodes | grep -A8 "Allocated resources"
```

> الرقم ده هو مجموع الـ **requests**، مش الاستخدام الحقيقي. ممكن يبقى 95% محجوز و 15% مستخدم.

الحلول بالترتيب:

1. راجع الـ requests، غالبًا حد كاتب أرقام كبيرة من غير ما يقيس. ابدأ من [المقال ده](/blog/kubernetes-requests-limits).
2. زوّد nodes، أو فعّل Cluster Autoscaler أو Karpenter.
3. لو الـ request أكبر من أكبر node عندك، عمرها ما هتتوزع.

## untolerated taint

الـ node عليها علامة بتمنع أي pod مش مسموحلها:

```bash
kubectl get nodes -o custom-columns=NAME:.metadata.name,TAINTS:.spec.taints
```

- `node-role.kubernetes.io/control-plane`: طبيعي، دي مش لتطبيقاتك.
- `node.kubernetes.io/disk-pressure` أو `not-ready`: الـ node نفسها تعبانة، صلّحها هي.
- taint مخصوص زي `gpu=true`: ضيف `tolerations` لو الـ pod فعلًا محتاجاها.

## didn't match node affinity/selector

الـ pod طالبة label مش موجودة:

```bash
kubectl get nodes --show-labels | grep disktype
```

صلّح الـ `nodeSelector`، أو ضيف الـ label: `kubectl label node n1 disktype=ssd`.

## unbound PersistentVolumeClaims

التخزين مش جاهز:

```bash
kubectl get pvc
kubectl get storageclass
```

- `storageClassName` مش موجود، أو مفيش default.
- الـ driver مش متسطب، زي EBS CSI على EKS.
- الـ volume في zone والـ nodes المتاحة في zone تانية. الرسالة ساعتها `volume node affinity conflict`.

التفاصيل في [شرح Persistent Volumes](/blog/kubernetes-persistent-volumes).

## didn't match topology spread / anti-affinity

كتبت "كل نسخة على node لوحدها"، وعندك 3 nodes وطالب 4 نسخ. خليها تفضيل بدل شرط: `preferredDuringSchedulingIgnoredDuringExecution`.

## مفيش Events خالص؟

- الـ scheduler نفسه واقع: `kubectl get pods -n kube-system`.
- فيه `ResourceQuota` مانعة. ساعتها الـ pod مش بتتعمل أصلًا، وهتلاقي السبب في `kubectl describe rs`.

## ملخص

| الكلمة | فكّر في |
|---|---|
| Insufficient | requests أو nodes |
| taint | tolerations أو node مريضة |
| affinity أو selector | labels |
| PersistentVolumeClaim | storage class أو zone |

لو الحالة `ContainerCreating` وقت طويل، دي حاجة مختلفة: الـ node اتحددت، والمشكلة في الشبكة أو الـ volume أو Secret ناقص.
