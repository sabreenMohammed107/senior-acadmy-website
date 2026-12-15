---
slug: kustomize-vs-helm
kind: article
tag: Kubernetes
icon: wheel
title: Kustomize ولا Helm؟ الفرق وإمتى تختار كل واحد
seo_title: الفرق بين Kustomize و Helm
excerpt: نفس التطبيق بالطريقتين، ومقارنة صريحة للمميزات والعيوب، وإزاي تستخدمهم مع بعض من غير تعقيد.
published_at: 2026-09-27
---
الاتنين بيحلوا نفس المشكلة: نفس التطبيق على كذا بيئة بفروق صغيرة. Helm بيعملها بقوالب، و Kustomize بيعملها بتعديلات فوق ملفات عادية.

## Kustomize في مثال

```text
base/
  deployment.yaml
  service.yaml
  kustomization.yaml
overlays/
  staging/kustomization.yaml
  prod/kustomization.yaml
```

`base/kustomization.yaml`:

```yaml
resources:
  - deployment.yaml
  - service.yaml
```

`overlays/prod/kustomization.yaml`:

```yaml
resources:
  - ../../base
namespace: prod
images:
  - name: my-api
    newTag: 1.4.0
replicas:
  - name: api
    count: 4
configMapGenerator:
  - name: api-config
    literals:
      - LOG_LEVEL=warning
patches:
  - target: { kind: Deployment, name: api }
    patch: |
      - op: replace
        path: /spec/template/spec/containers/0/resources/limits/memory
        value: 1Gi
```

```bash
kubectl kustomize overlays/prod     # preview
kubectl apply -k overlays/prod
```

الملفات في `base` هي YAML عادي تقدر تطبقه لوحده. مفيش أقواس ولا شروط.

## المقارنة

| | Kustomize | Helm |
|---|---|---|
| الأسلوب | تعديلات فوق YAML | قوالب وقيم |
| محتاج تسطيب | لأ، جوه kubectl | أيوه |
| شروط وتكرار | لأ | أيوه |
| نشر للناس | ضعيف | ممتاز |
| rollback جاهز | لأ، من Git | أيوه |
| سهولة القراية | عالية | بتقل مع الوقت |
| مكتبة جاهزة | لأ | آلاف الـ charts |

## أختار إيه؟

**Kustomize لو:** تطبيقاتك إنت، والفرق بين البيئات قليل: عدد نسخ، و image، وموارد.

**Helm لو:** بتسطب برامج حد تاني، أو بتوزع تطبيقك على عملاء، أو عندك 30 خدمة شبه بعض وعايز قالب واحد.

## الاتنين مع بعض

شائع جدًا: Helm للبرامج الجاهزة زي Prometheus، و Kustomize لتطبيقاتكم. و [Argo CD](/blog/argocd-gitops-tutorial) بيفهم الاتنين.

ولو chart جاهز ناقصه حاجة صغيرة مش موجودة في الـ values، تقدر تعدّل خرجه:

```yaml
helmCharts:
  - name: ingress-nginx
    repo: https://kubernetes.github.io/ingress-nginx
    version: 4.11.3
    releaseName: web
patches:
  - path: extra-labels.yaml
```

وده محتاج `kustomize build --enable-helm`.

## حاجتين تاخد بالك منهم

**الـ configMapGenerator** بيضيف hash للاسم، وده مقصود: أي تعديل بيعمل rollout لوحده. بس الـ ConfigMaps القديمة بتفضل موجودة، ومحتاجة حد ينضفها، زي `--prune` أو Argo CD.

**تغيير الاسم في الـ patch:** الـ `target` بيدوّر على الاسم الأصلي في الـ base، مش بعد `namePrefix`.

## الخلاصة

ابدأ بالأبسط. لو لقيت نفسك بتكتب 15 patch لكل بيئة، ده وقت Helm. ولو لقيت الـ chart بتاعك كله `if`، ده وقت تبسّط.
