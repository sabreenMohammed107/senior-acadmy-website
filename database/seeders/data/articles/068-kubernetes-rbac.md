---
slug: kubernetes-rbac
kind: lesson
tag: Kubernetes
icon: wheel
title: شرح Kubernetes RBAC: إدي كل واحد صلاحياته بس
seo_title: شرح Kubernetes RBAC بالعربي
excerpt: الفرق بين Role و ClusterRole و Binding، ومثال لصلاحيات مطور و CI، وإزاي تختبر الصلاحية قبل ما تديها.
published_at: 2026-07-19
---
لو الفريق كله داخل بحساب admin، أي حد ممكن يمسح namespace بأمر. RBAC بيخليك تقول: مين، يعمل إيه، على إيه، وفين.

## أربع أنواع وبس

| | جوه namespace واحد | الـ cluster كله |
|---|---|---|
| الصلاحيات | `Role` | `ClusterRole` |
| مين ياخدها | `RoleBinding` | `ClusterRoleBinding` |

كل الصلاحيات إضافة. مفيش "امنع". اللي مش مسموح صراحة، ممنوع.

## مثال: حساب للـ CI

محتاج يعمل deploy في `shop` بس:

```yaml
apiVersion: v1
kind: ServiceAccount
metadata:
  name: ci
  namespace: shop
---
apiVersion: rbac.authorization.k8s.io/v1
kind: Role
metadata:
  name: deployer
  namespace: shop
rules:
  - apiGroups: ["apps"]
    resources: ["deployments"]
    verbs: ["get", "list", "watch", "patch", "update"]
  - apiGroups: [""]
    resources: ["pods", "pods/log"]
    verbs: ["get", "list"]
---
apiVersion: rbac.authorization.k8s.io/v1
kind: RoleBinding
metadata:
  name: ci-deployer
  namespace: shop
roleRef:
  apiGroup: rbac.authorization.k8s.io
  kind: Role
  name: deployer
subjects:
  - kind: ServiceAccount
    name: ci
    namespace: shop
```

`apiGroups: [""]` الفاضية هي المجموعة الأساسية: pods و services و secrets. و `apps` فيها deployments. تعرف كل حاجة في أنهي مجموعة بـ `kubectl api-resources`.

واعمل token مؤقت:

```bash
kubectl create token ci -n shop --duration=1h
```

## اختبر قبل ما تدي

```bash
kubectl auth can-i patch deployments -n shop --as=system:serviceaccount:shop:ci
kubectl auth can-i get secrets -n shop --as=system:serviceaccount:shop:ci
kubectl auth can-i --list -n shop --as=system:serviceaccount:shop:ci
```

الأول لازم يقول yes، والتاني no.

## صلاحيات جاهزة

Kubernetes فيه `view` و `edit` و `admin`. عشان تدي مطور صلاحية قراية في namespace:

```bash
kubectl create rolebinding sara-view --clusterrole=view --user=sara -n shop
```

استخدام `ClusterRole` مع `RoleBinding` بيخلي الصلاحية جوه الـ namespace ده بس. و `view` مش بتشوف الـ Secrets، وده مقصود.

## صلاحيات أخطر من شكلها

- **`create pods`:** اللي يقدر يعمل pod يقدر يقرا أي Secret في نفس الـ namespace، لأنه يربطه بالـ pod.
- **`pods/exec`:** دخول جوه التطبيق بكل اللي معاه.
- **`*` في الـ verbs أو resources:** بتشمل أي حاجة تتضاف بعدين.
- **`escalate` و `bind`:** يقدر يدي نفسه صلاحيات أكتر.

## الناس بتدخل منين؟

Kubernetes معندوش مستخدمين جواه. على EKS بتربط IAM roles بـ access entries، وفي الشركات غالبًا OIDC مع نظام الدخول بتاعها. اربط الصلاحيات بـ **groups** مش بأشخاص، عشان لما حد يمشي تشيله من مكان واحد.

## Forbidden؟

الرسالة كاملة وبتقول كل حاجة: مين، وعايز إيه، وفين. خد منها الـ verb والـ resource وضيفهم بالظبط، وما تديش `cluster-admin` عشان "تشتغل وخلاص". وبعد الصلاحيات، اقفل الشبكة بـ [Network Policies](/blog/kubernetes-network-policy).
