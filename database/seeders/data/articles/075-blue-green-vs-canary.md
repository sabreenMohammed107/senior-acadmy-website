---
slug: blue-green-vs-canary
kind: article
tag: CI/CD
icon: pipeline
title: الفرق بين Blue-Green و Canary و Rolling deployment
seo_title: الفرق بين Blue-Green و Canary deployment
excerpt: كل طريقة بتنزّل الإصدار الجديد إزاي، وبتكلف كام، وبترجع بسرعة قد إيه، وتختار إيه على حسب حجم تطبيقك.
published_at: 2025-04-15
---
الإصدار الجديد عدّى كل الـ tests، وبرضه ممكن يقع مع مستخدمين حقيقيين. السؤال: لما يقع، كام واحد هيتأثر، وهترجع في قد إيه؟

## الطرق

**Rolling:** بيستبدل النسخ واحدة واحدة. الافتراضي في Kubernetes.

**Blue-Green:** بيئتين كاملتين. القديمة (blue) شغالة، والجديدة (green) بتتجهز وتتختبر، وبعدين تحوّل الكل مرة واحدة. لو فيه مشكلة ترجّع التحويل.

**Canary:** تبعت 5% من المستخدمين للجديد، وتراقب، وبعدين 25% ثم 50% ثم الكل.

## المقارنة

| | Rolling | Blue-Green | Canary |
|---|---|---|---|
| تكلفة زيادة | قليلة | ضعف البيئة مؤقتًا | قليلة |
| مين بيتأثر لو وقع | بيزيد تدريجيًا | الكل لحظة التحويل | نسبة صغيرة |
| الرجوع | دقايق | ثواني | ثواني |
| نسختين شغالين مع بعض | أيوه | لحظة التحويل | أيوه، لمدة أطول |
| محتاج مراقبة قوية | شوية | شوية | ضروري |

## Blue-Green على Kubernetes

Deployment لكل لون، والـ Service بتشاور على واحد:

```bash
kubectl apply -f api-green.yaml
kubectl rollout status deploy/api-green
kubectl patch svc api -p '{"spec":{"selector":{"app":"api","color":"green"}}}'
```

وللرجوع نفس الأمر بـ `blue`. سيب القديمة شغالة ساعة قبل ما تمسحها.

## Canary أوتوماتيك

بدل ما حد يقعد يراقب، Argo Rollouts بيعملها:

```yaml
strategy:
  canary:
    steps:
      - setWeight: 10
      - pause: { duration: 10m }
      - setWeight: 50
      - pause: { duration: 10m }
```

ولما تربطه بمقياس من Prometheus، هيرجع لوحده لو نسبة الأخطاء زادت.

## المشكلة المشتركة: الداتابيز

في التلاتة، النسختين القديمة والجديدة بيشتغلوا على نفس الداتابيز، ولو للحظات. فأي تغيير لازم يناسب الاتنين. ده أهم من اختيار الطريقة نفسها، وشرحه في [database migrations](/blog/database-migrations-ci-cd).

## أختار إيه؟

- **معظم المشاريع:** Rolling مع [readiness probe مظبوطة](/blog/kubernetes-rolling-update). ما تعقدهاش.
- **محتاج تختبر على بيئة production قبل التحويل، أو الرجوع لازم فوري:** Blue-Green.
- **مستخدمين كتير ومراقبة كويسة:** Canary. لو عندك 50 طلب في الساعة، نسبة 5% مش هتقولك أي حاجة.

وفيه اختيار رابع بيكمّلهم: feature flag. الكود ينزل للكل وهو مقفول، وتفتحه للي إنت عايزه من غير deploy.
