---
slug: kubernetes-ingress
kind: lesson
tag: Kubernetes
icon: wheel
title: شرح Kubernetes Ingress و Gateway API: دومين واحد وخدمات كتير
seo_title: شرح Kubernetes Ingress و Gateway API
excerpt: ملف Ingress كامل مع HTTPS، ومعنى ingress controller، وحل 404 و 503، وليه الجديد هو Gateway API.
published_at: 2026-06-15
---
عندك خدمة للموقع وخدمة للـ API، وعايز الاتنين على دومين واحد بـ HTTPS. الـ Ingress هو اللي بيقول: الطلب ده يروح فين.

## حاجتين مش واحدة

- **Ingress:** ملف فيه القواعد.
- **Ingress controller:** البرنامج اللي بيقرا القواعد وينفذها، زي Traefik أو HAProxy أو AWS Load Balancer Controller.

لو عملت الملف ومفيش controller متسطب، مش هيحصل أي حاجة ومش هيطلعلك error. دي أول حاجة تتأكد منها:

```bash
kubectl get ingressclass
```

## ملف كامل

```yaml
apiVersion: networking.k8s.io/v1
kind: Ingress
metadata:
  name: shop
  annotations:
    cert-manager.io/cluster-issuer: letsencrypt
spec:
  ingressClassName: traefik
  tls:
    - hosts: [shop.example.com]
      secretName: shop-tls
  rules:
    - host: shop.example.com
      http:
        paths:
          - path: /api
            pathType: Prefix
            backend:
              service:
                name: api
                port:
                  number: 80
          - path: /
            pathType: Prefix
            backend:
              service:
                name: web
                port:
                  number: 80
```

الـ annotation بتخلي cert-manager يجيب شهادة Let's Encrypt ويجددها، لو متسطب عندك.

## مشاكل شائعة

| اللي بتشوفه | السبب غالبًا |
|---|---|
| 404 من الـ controller | الـ `host` مش مطابق، أو `ingressClassName` غلط |
| 404 من تطبيقك | التطبيق مستني `/users` وبيوصله `/api/users` |
| 503 | الـ service مالهاش pods جاهزة |
| 502 | `targetPort` غلط |
| شهادة غلط | cert-manager لسه ما خلصش: `kubectl describe certificate` |

اختبر قبل ما تغيّر الـ DNS:

```bash
curl --resolve shop.example.com:443:203.0.113.50 https://shop.example.com/api/health
```

## طب و Gateway API؟

الـ Ingress محدود: أي حاجة زي تقسيم الترافيك بالنسب أو تعديل headers بتتعمل بـ annotations مختلفة لكل controller. الـ **Gateway API** هو الجيل الجديد اللي بيحل ده، وبيفصل المسؤوليات: فريق البنية بيعمل `Gateway`، وكل فريق بيعمل `HTTPRoute` بتاعه:

```yaml
apiVersion: gateway.networking.k8s.io/v1
kind: HTTPRoute
metadata:
  name: api
spec:
  parentRefs:
    - name: main-gateway
  hostnames: [shop.example.com]
  rules:
    - matches:
        - path:
            type: PathPrefix
            value: /api
      backendRefs:
        - name: api-v1
          port: 80
          weight: 90
        - name: api-v2
          port: 80
          weight: 10
```

لاحظ الـ `weight`: ده [canary](/blog/blue-green-vs-canary) جاهز.

## أختار إيه؟

الـ Ingress شغال ومستقر بس مش هيتضافله مميزات جديدة. لو بتبدأ مشروع جديد، شوف controller بيدعم Gateway API. ولو عندك Ingress شغال كويس، مفيش استعجال. الفكرة واحدة، واللي اتعلمته هينفعك في الاتنين.
