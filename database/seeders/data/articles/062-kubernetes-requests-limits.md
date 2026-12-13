---
slug: kubernetes-requests-limits
kind: article
tag: Kubernetes
icon: wheel
title: شرح requests و limits في Kubernetes من غير تخمين
seo_title: شرح requests و limits في Kubernetes
excerpt: الفرق بينهم، وليه عدّي حد الـ CPU بيبطّأ وحد الذاكرة بيقتل، وإزاي تختار أرقام صح من الاستخدام الحقيقي.
published_at: 2026-05-02
---
لو ما كتبتهمش، pod واحدة ممكن تاكل السيرفر كله وتوقّع جيرانها. ولو كتبت أرقام عشوائية، هتدفع في سيرفرات فاضية أو تطبيقك هيتقتل.

## الفرق

- **`requests`:** المحجوز. الـ scheduler بيستخدمه عشان يختار node فيها مكان.
- **`limits`:** الحد الأقصى وقت التشغيل.

الـ scheduler بيبص على المحجوز مش على الاستخدام الحقيقي. فممكن node تبقى CPU بتاعها 10% وبرضه "مليانة".

## CPU غير الذاكرة

| | عدّى الـ limit |
|---|---|
| CPU | بيتبطّأ (throttling)، ومش بيموت |
| Memory | بيتقتل: `OOMKilled` |

عشان كده نصيحة منتشرة:

- **الذاكرة:** حط request و limit دايمًا.
- **CPU:** حط request دايمًا. والـ limit فكّر فيها، لأنها بتبطّأ التطبيق حتى لو السيرفر فاضي.

## الوحدات

- `100m` يعني 0.1 من core.
- `256Mi` يعني 256 ميبي بايت. خد بالك من `256m` للذاكرة: دي أقل من بايت، وغلطة بتحصل فعلًا.

## أختار الأرقام إزاي؟

شغّل التطبيق أسبوع وقيس:

```bash
kubectl top pod -l app=api --containers
```

ولو عندك Prometheus:

```promql
quantile_over_time(0.95,
  container_memory_working_set_bytes{container="api"}[7d])
```

نقطة بداية معقولة:

| | القيمة |
|---|---|
| CPU request | الاستخدام المعتاد وقت الشغل |
| Memory request | حوالي p95 |
| Memory limit | أعلى قيمة شفتها زائد 20 لـ 30% |

وراجعهم كل شهرين، لأن التطبيق بيتغير. أداة VPA في وضع `Off` بتقترحلك أرقام من غير ما تغيّر حاجة.

## QoS: مين يتقتل الأول؟

لما ذاكرة الـ node نفسها تخلص، Kubernetes بيرتب الضحايا:

1. **BestEffort:** من غير requests ولا limits. أول واحد يمشي.
2. **Burstable:** عنده requests أقل من الـ limits.
3. **Guaranteed:** الاتنين متساويين في الـ CPU والذاكرة. آخر واحد.

## حد أدنى للكل

عشان محدش ينسى، اعمل قيم افتراضية للـ namespace:

```yaml
apiVersion: v1
kind: LimitRange
metadata:
  name: defaults
spec:
  limits:
    - type: Container
      defaultRequest: { cpu: 50m, memory: 128Mi }
      default: { memory: 256Mi }
```

ومع `ResourceQuota` تحدد سقف لكل فريق.

## ليها علاقة بإيه تاني؟

- الـ [HPA](/blog/kubernetes-hpa) بيحسب النسبة من الـ requests، ومن غيرها مش هيشتغل.
- requests عالية زيادة هي السبب الأول لـ [pod واقفة Pending](/blog/kubernetes-pod-pending).
- requests أعلى من الاستخدام بكتير معناها [فلوس ضايعة](/blog/aws-cost-optimization) كل شهر.
