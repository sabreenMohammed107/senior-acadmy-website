---
slug: kubernetes-service-types
kind: article
tag: Kubernetes
icon: wheel
title: أنواع Kubernetes Services: الفرق بين ClusterIP و NodePort و LoadBalancer
seo_title: الفرق بين ClusterIP و NodePort و LoadBalancer
excerpt: كل نوع بيفتح التطبيق لمين، وبيتكلف كام، وخطوات حل مشكلة service مش بتوصل للـ pods.
published_at: 2026-09-03
---
كل pod ليها IP، بس بيتغير كل ما تتعمل من جديد. الـ Service بيدّي عنوان ثابت واسم، ويوزع الطلبات على الـ pods السليمة اللي وراه.

## الأنواع

| النوع | مين يوصله | إمتى |
|---|---|---|
| `ClusterIP` | اللي جوه الـ cluster بس | الافتراضي، ومعظم خدماتك |
| `NodePort` | أي حد يوصل لـ IP السيرفر على بورت 30000 لـ 32767 | تجربة، أو ورا load balancer عندك |
| `LoadBalancer` | الإنترنت، بعنوان من الكلاود | خدمة واحدة محتاجة عنوان لوحدها |
| `ExternalName` | اسم بيشاور على خدمة بره | داتابيز خارجية |

كل نوع مبني على اللي قبله: الـ LoadBalancer بيعمل NodePort و ClusterIP تحته.

## مثال

```yaml
apiVersion: v1
kind: Service
metadata:
  name: api
spec:
  selector:
    app: api
  ports:
    - port: 80
      targetPort: 8000
```

- `port`: اللي الناس بتكلمه.
- `targetPort`: البورت اللي التطبيق سامع عليه جوه الـ pod.

أي pod تانية تقدر تكلمه بـ `http://api`، ومن namespace تاني بـ `http://api.shop`.

## ليه ما تعملش LoadBalancer لكل خدمة؟

لأن كل واحد بيعمل load balancer حقيقي على الكلاود، وبتدفع فيه. لو عندك 10 خدمات ويب، اعمل واحد بس وحط وراه [Ingress أو Gateway](/blog/kubernetes-ingress) يوزع بالدومين والمسار.

## الـ service مش شغالة؟

امشي بالترتيب:

1. **فيه pods وراها؟**

```bash
kubectl get endpointslices -l kubernetes.io/service-name=api
```

لو فاضية، يبقى الـ `selector` مش مطابق للـ labels، أو الـ pods مش Ready:

```bash
kubectl get pods --show-labels
```

2. **البورت صح؟** جرّب الـ pod مباشرة:

```bash
kubectl port-forward pod/api-x 8000:8000
curl localhost:8000
```

لو ده شغال والـ service لأ، راجع `targetPort`.

3. **الاسم بيتعرف؟**

```bash
kubectl run t --rm -it --image=busybox:1.36 -- nslookup api
```

4. **فيه NetworkPolicy بتمنع؟** شوف [شرح Network Policies](/blog/kubernetes-network-policy).

5. **`LoadBalancer` واقف على `<pending>`:** الـ cluster مش على كلاود، أو الـ controller بتاع الكلاود مش متسطب. على kind أو سيرفراتك استخدم MetalLB، أو استخدم `port-forward` للتجربة.

## Headless service

لو كتبت `clusterIP: None`، الاسم هيرجّع IPs الـ pods نفسها بدل عنوان واحد. ده مستخدم مع الداتابيز، لما العميل محتاج يعرف كل نسخة بالاسم. مرتبط بـ [StatefulSet](/blog/deployment-vs-statefulset).
