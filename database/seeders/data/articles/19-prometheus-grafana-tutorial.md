---
slug: prometheus-grafana-tutorial
kind: lesson
tag: Monitoring
icon: chart
title: شرح Prometheus و Grafana بالعربي: أول dashboard وأول alert
seo_title: شرح Prometheus و Grafana بالعربي عملي
excerpt: شغّل Prometheus و Grafana على جهازك بـ Docker Compose، اتعلم PromQL من الصفر، واكتب alert مفيد مش مزعج، خطوة بخطوة.
published_at: 2026-12-13
---
من غير مراقبة، أول واحد هيعرف إن الموقع واقع هو العميل. Prometheus بيجمع الأرقام ويحفظها، و Grafana بيرسمها. في الدرس ده هتشغّل الاتنين وتكتب أول تنبيه.

## بيشتغلوا مع بعض إزاي؟

![Prometheus بيسحب الـ metrics من exporters وبيبعت لـ Grafana و Alertmanager](/assets/blog/diagrams/prometheus-grafana-tutorial.webp)

- **Exporter:** برنامج صغير بيعرض أرقام على صفحة `/metrics`.
- **Prometheus:** بيزور الصفحات دي كل كام ثانية (pull) ويخزن الأرقام بوقتها.
- **Grafana:** بيسأل Prometheus ويرسم.
- **Alertmanager:** بيستقبل التنبيهات ويبعتها لـ Slack أو الإيميل.

## شغّلهم بـ Docker Compose

ملف `compose.yaml`:

```yaml
services:
  prometheus:
    image: prom/prometheus:latest
    ports: ["9090:9090"]
    volumes:
      - ./prometheus.yml:/etc/prometheus/prometheus.yml:ro
      - ./alerts.yml:/etc/prometheus/alerts.yml:ro
      - promdata:/prometheus

  node-exporter:
    image: prom/node-exporter:latest

  grafana:
    image: grafana/grafana:latest
    ports: ["3000:3000"]
    volumes:
      - grafana:/var/lib/grafana

volumes:
  promdata:
  grafana:
```

ملف `prometheus.yml`:

```yaml
global:
  scrape_interval: 15s

rule_files:
  - alerts.yml

scrape_configs:
  - job_name: prometheus
    static_configs:
      - targets: ["localhost:9090"]
  - job_name: node
    static_configs:
      - targets: ["node-exporter:9100"]
```

استخدمنا `latest` عشان ده lab. في الشغل ثبّت رقم نسخة. وما تشغّلش الأمر الجاي قبل ما تعمل ملف `alerts.yml` من القسم اللي تحت، لأن الـ config بيشاور عليه:

```bash
docker compose up -d
```

افتح `http://localhost:9090/targets` واتأكد إن الاتنين حالتهم **UP**.

## PromQL في خمس أمثلة

| السؤال | الـ query |
|---|---|
| مين شغال؟ | `up` |
| نسبة استهلاك المعالج | `100 - avg by(instance)(rate(node_cpu_seconds_total{mode="idle"}[5m])) * 100` |
| الذاكرة المتاحة بالنسبة | `node_memory_MemAvailable_bytes / node_memory_MemTotal_bytes * 100` |
| طلبات في الثانية | `sum(rate(http_requests_total[5m]))` |
| نسبة الأخطاء | `sum(rate(http_requests_total{status=~"5.."}[5m])) / sum(rate(http_requests_total[5m]))` |

آخر اتنين محتاجين تطبيقك نفسه يعرض metric بالاسم ده، وأسماء الـ labels بتختلف حسب المكتبة.

أهم function هي `rate`. الـ counter رقم بيزيد بس، فقيمته لوحدها مش مفيدة. `rate` بتقولك بيزيد بسرعة قد إيه في الثانية.

## أول dashboard في Grafana

1. افتح `http://localhost:3000` وادخل بـ admin و admin، وغيّر الباسورد.
2. **Connections ← Data sources ← Prometheus**، والعنوان `http://prometheus:9090`.
3. **Dashboards ← New ← Import**، واكتب الرقم `1860` عشان تجيب dashboard جاهز لـ node exporter.
4. اعمل panel بنفسك بـ query المعالج اللي فوق.

لاحظ إن العنوان `prometheus` مش `localhost`، لأن Grafana جوه container تاني. السبب مشروح في [درس Docker Compose](/blog/docker-compose-tutorial).

## أول alert

ملف `alerts.yml`:

```yaml
groups:
  - name: basics
    rules:
      - alert: TargetDown
        expr: up == 0
        for: 2m
        labels:
          severity: critical
        annotations:
          summary: "{{ $labels.instance }} is down"

      - alert: DiskAlmostFull
        expr: |
          node_filesystem_avail_bytes{fstype!~"tmpfs|overlay"}
            / node_filesystem_size_bytes{fstype!~"tmpfs|overlay"} < 0.10
        for: 10m
        labels:
          severity: warning
        annotations:
          summary: "Less than 10% left on {{ $labels.mountpoint }}"
```

السطر `for` مهم: المشكلة لازم تستمر المدة دي قبل ما يبعت. من غيره هتصحى على كل هزة بسيطة. جرّبه بـ `docker compose stop node-exporter` وراقب تاب **Alerts**.

## تراقب إيه؟ أربع إشارات ذهبية

1. **Latency:** الطلب بياخد وقت قد إيه. بص على p95 مش المتوسط.
2. **Traffic:** عدد الطلبات.
3. **Errors:** نسبة الفشل.
4. **Saturation:** قربنا نخلص الموارد قد إيه.

> نبّه على اللي المستخدم بيحس بيه. "المعالج 80%" ممكن يبقى طبيعي، بس "5% من الطلبات بتفشل" لازم حد يصحى له. وده أساس [الـ SLO](/blog/sre-slo).

## أسئلة شائعة

### الفرق بين metrics و logs و traces؟

الـ metrics بتقولك فيه مشكلة. الـ traces بتقولك في أنهي service. الـ logs بتقولك ليه.

### إزاي أركّبه على Kubernetes؟

الطريق الشائع هو Helm chart اسمه `kube-prometheus-stack`، وبيجيب Prometheus و Grafana و Alertmanager و dashboards جاهزة. لو الـ pods بتقع، راجع [حل CrashLoopBackOff](/blog/kubernetes-crashloopbackoff).
