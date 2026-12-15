---
slug: kubernetes-network-policy
kind: lesson
tag: Kubernetes
icon: wheel
title: شرح Kubernetes Network Policies: امنع أي pod تكلم أي pod
seo_title: شرح Network Policies في Kubernetes
excerpt: ابدأ بمنع الكل وبعدين افتح اللي محتاجه، مع ملفات جاهزة، وغلطة الـ DNS اللي بيقع فيها الكل.
published_at: 2026-07-12
---
افتراضيًا أي pod في الـ cluster تقدر تكلم أي pod تانية، حتى في namespace تاني. يعني لو حد اخترق الموقع، الداتابيز قدامه. الـ NetworkPolicy بتقفل ده.

## قبل أي حاجة: الـ CNI بيدعمها؟

الملف ممكن يتقبل ومحدش ينفذه. Calico و Cilium بيدعموا. على EKS لازم تفعّلها في VPC CNI. وعلى kind الإصدارات القديمة مش بتدعم، فجرّب بنفسك بعد ما تطبق.

## ابدأ بمنع الكل

```yaml
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: default-deny
  namespace: shop
spec:
  podSelector: {}
  policyTypes: [Ingress, Egress]
```

`podSelector: {}` يعني كل الـ pods في الـ namespace.

## افتح الـ DNS

أول حاجة هتتكسر بعد الملف اللي فات هي الأسماء. كل التطبيقات هتقول `could not resolve host`:

```yaml
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: allow-dns
  namespace: shop
spec:
  podSelector: {}
  policyTypes: [Egress]
  egress:
    - to:
        - namespaceSelector:
            matchLabels:
              kubernetes.io/metadata.name: kube-system
      ports:
        - { protocol: UDP, port: 53 }
        - { protocol: TCP, port: 53 }
```

## اسمح للـ api بس يكلم الداتابيز

```yaml
apiVersion: networking.k8s.io/v1
kind: NetworkPolicy
metadata:
  name: db-from-api
  namespace: shop
spec:
  podSelector:
    matchLabels: { app: db }
  policyTypes: [Ingress]
  ingress:
    - from:
        - podSelector:
            matchLabels: { app: api }
      ports:
        - { protocol: TCP, port: 5432 }
```

ولأننا قفلنا الخروج كمان، الـ `api` محتاج policy تانية بـ `egress` للداتابيز. الاتصال لازم يتسمح من الناحيتين.

## الشرطة اللي بتغيّر المعنى

```yaml
from:
  - namespaceSelector: { matchLabels: { team: web } }
    podSelector: { matchLabels: { app: web } }
```

ده معناه: pod اسمها web **و** في namespace بتاع الفريق.

```yaml
from:
  - namespaceSelector: { matchLabels: { team: web } }
  - podSelector: { matchLabels: { app: web } }
```

وده معناه: أي حاجة من الـ namespace **أو** أي web عندي. شرطة واحدة فرّقت بين قفل وفتح.

## جرّب

```bash
kubectl run t --rm -it -n shop --image=busybox:1.36 -- nc -zv -w 3 db 5432
kubectl run t --rm -it -n shop --labels=app=api --image=busybox:1.36 -- nc -zv -w 3 db 5432
```

الأول المفروض يفشل. التاني ينجح لو سمحت بالـ egress.

## تطبقها إزاي على نظام شغال؟

1. ابدأ بـ namespace مش مهم.
2. اقفل الـ `Ingress` بس الأول، وسيب الـ `Egress`.
3. راقب يومين، وبعدين كمّل.

ابدأ بالداتابيز: policy واحدة عليها بتدي أكبر فايدة. وكمّل الحماية بـ [RBAC](/blog/kubernetes-rbac).
