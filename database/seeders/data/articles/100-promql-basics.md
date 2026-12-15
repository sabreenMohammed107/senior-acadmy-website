---
slug: promql-basics
kind: lesson
tag: Monitoring
icon: chart
title: شرح PromQL: أهم 10 queries هتحتاجهم في Prometheus
seo_title: شرح PromQL بالعربي بأمثلة عملية
excerpt: الفرق بين rate و increase، وحساب نسبة الأخطاء و p95، وقواعد بتمنع النتايج الغلط.
published_at: 2026-01-06
---
سطّبت Prometheus والأرقام بتتجمع. بس عشان تسألها سؤال محتاج PromQL. وهي صعبة في أول يوم بس، لأن معظم الشغل بيتعمل بنفس الكام شكل.

لو لسه ما سطبتوش، ابدأ من [درس Prometheus و Grafana](/blog/prometheus-grafana-tutorial).

## أنواع الأرقام

- **Counter:** بيزيد بس، زي عدد الطلبات. لوحده مالوش معنى، لازم `rate`.
- **Gauge:** بيطلع وينزل، زي الذاكرة. تقراه زي ما هو.
- **Histogram:** توزيع، زي وقت الرد. تحسب منه p95.

## العشرة

**1. طلبات في الثانية:**

```promql
sum(rate(http_requests_total[5m]))
```

**2. مقسمة حسب الخدمة:**

```promql
sum by (service) (rate(http_requests_total[5m]))
```

**3. نسبة الأخطاء:**

```promql
100 * sum(rate(http_requests_total{status=~"5.."}[5m]))
    / sum(rate(http_requests_total[5m]))
```

**4. وقت الرد p95:**

```promql
histogram_quantile(0.95,
  sum by (le) (rate(http_request_duration_seconds_bucket[5m])))
```

**5. CPU للسيرفر:**

```promql
100 - avg by (instance) (rate(node_cpu_seconds_total{mode="idle"}[5m])) * 100
```

**6. الذاكرة المستخدمة:**

```promql
100 * (1 - node_memory_MemAvailable_bytes / node_memory_MemTotal_bytes)
```

**7. الديسك هيخلص خلال 4 ساعات؟**

```promql
predict_linear(node_filesystem_avail_bytes{mountpoint="/"}[6h], 4 * 3600) < 0
```

**8. أعلى 5 pods في الذاكرة:**

```promql
topk(5, sum by (pod) (container_memory_working_set_bytes{container!=""}))
```

**9. مقارنة بنفس الوقت الأسبوع اللي فات:**

```promql
sum(rate(http_requests_total[5m]))
  / sum(rate(http_requests_total[5m] offset 1w))
```

**10. حاجة وقعت:**

```promql
up == 0
```

## rate ولا increase؟

- `rate`: المعدل في الثانية. للرسومات والـ alerts.
- `increase`: الزيادة في الفترة كلها. لسؤال زي "كام طلب في آخر ساعة؟".

`increase` ممكن تطلع كسور زي 4.02، لأن Prometheus بيقدّر الأطراف. ده طبيعي.

## قواعد تحميك

1. **`rate` قبل `sum`، مش العكس.** لو جمعت الأول، أي restart لـ pod هيبان كأن العداد رجع والنتيجة هتبقى غلط.
2. **المدى أربع أضعاف فترة السحب على الأقل.** لو بيسحب كل 30 ثانية، استخدم `[2m]` فأكتر. في Grafana استخدم `$__rate_interval`.
3. **ما تاخدش متوسط p95 لكذا سيرفر.** اجمع الـ buckets بـ `sum by (le)` وبعدين احسب.
4. **انتبه للـ labels.** عملية بين مقياسين بتشتغل لو الـ labels متطابقة. لو النتيجة فاضية، ده السبب غالبًا.

## ما تحطش label بقيم كتير

`user_id` أو الـ URL كامل كـ label بيعمل ملايين السلاسل وبيوقّع Prometheus من الذاكرة. الـ labels للقيم القليلة المحدودة: method و status و service.

الخطوة الجاية: حوّل أهم تلاتة لـ [alerts بـ Alertmanager](/blog/alertmanager-tutorial).
