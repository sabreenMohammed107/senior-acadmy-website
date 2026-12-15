---
slug: configmap-vs-secret
kind: lesson
tag: Kubernetes
icon: wheel
title: الفرق بين ConfigMap و Secret في Kubernetes وإزاي تستخدمهم صح
seo_title: الفرق بين ConfigMap و Secret في Kubernetes
excerpt: الـ Secret مش متشفر زي ما فاكر. إزاي تمرر الإعدادات، وليه التعديل مش بيوصل للتطبيق، وبدائل آمنة للأسرار.
published_at: 2025-12-12
---
نفس الـ image لازم تشتغل على staging و production من غير ما تتبني تاني. الفرق بيبقى في الإعدادات، وهنا بييجي دور الاتنين دول.

## الفرق

| | ConfigMap | Secret |
|---|---|---|
| لإيه | روابط، أرقام، ملفات إعداد | باسوردات، tokens، شهادات |
| شكل التخزين | نص عادي | base64 |
| متشفر | لأ | لأ، إلا لو فعّلت التشفير في etcd |
| الحد الأقصى | 1MiB | 1MiB |

أهم سطر هو التالت. **base64 مش تشفير.** أي حد يقدر يقرا الـ Secret من الـ cluster بيشوفه بأمر واحد. الفرق الحقيقي إنك تقدر تدي صلاحيات مختلفة لكل نوع بـ [RBAC](/blog/kubernetes-rbac).

## الاستخدام كـ متغيرات

```yaml
apiVersion: v1
kind: ConfigMap
metadata:
  name: api-config
data:
  LOG_LEVEL: info
  CACHE_TTL: "300"
---
apiVersion: apps/v1
kind: Deployment
metadata:
  name: api
spec:
  selector:
    matchLabels: { app: api }
  template:
    metadata:
      labels: { app: api }
    spec:
      containers:
        - name: api
          image: my-api:1.4.0
          envFrom:
            - configMapRef:
                name: api-config
          env:
            - name: DB_PASSWORD
              valueFrom:
                secretKeyRef:
                  name: db
                  key: password
```

الأرقام في ConfigMap لازم بين علامتين تنصيص، وإلا هتاخد error.

## أو كملف

```yaml
volumeMounts:
  - name: conf
    mountPath: /etc/nginx/conf.d
    readOnly: true
volumes:
  - name: conf
    configMap:
      name: nginx-conf
```

## عدّلت الـ ConfigMap والتطبيق ما حسّش؟

- **كمتغيرات:** مش هتتغير أبدًا غير لما الـ pod تتعمل من جديد.
- **كملف:** بيتحدث بعد دقيقة تقريبًا، بس التطبيق لازم يعيد قرايته. ولو استخدمت `subPath` مش هيتحدث خالص.

الحل البسيط:

```bash
kubectl rollout restart deploy/api
```

والأحسن إن اسم الـ ConfigMap يتغير مع كل تعديل، فالـ deployment يعمل rollout لوحده وتقدر ترجع. [Kustomize](/blog/kustomize-vs-helm) بيعمل ده بـ `configMapGenerator`.

## إزاي تحط الأسرار في Git؟

ما تحطش ملف Secret العادي. عندك:

- **External Secrets Operator:** السر في AWS Secrets Manager أو Vault، وفي Git بس اسمه.
- **Sealed Secrets:** متشفر بمفتاح عند الـ cluster، فآمن في Git.
- **SOPS:** بيشفّر القيم جوه ملف YAML.

لو شغال GitOps، الأول هو الأكتر استخدامًا في الشركات اللي على الكلاود.

## CreateContainerConfigError

معناها إن الـ ConfigMap أو الـ Secret أو الـ key مش موجود. `kubectl describe pod` هيقولك الاسم الناقص. وغالبًا يا غلطة إملائية، يا معمول في namespace تاني، لأنهم مش بيتشافوا بين الـ namespaces.
