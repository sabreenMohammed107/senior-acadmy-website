---
slug: loki-logs-tutorial
kind: lesson
tag: Monitoring
icon: chart
title: درس Loki: جمّع لوج كل السيرفرات في مكان واحد مع Grafana
seo_title: شرح Grafana Loki لتجميع اللوج بالعربي
excerpt: تشغيل Loki و Alloy و Grafana بـ Docker Compose، وكتابة LogQL، وليه الـ labels القليلة سر السرعة.
published_at: 2026-04-27
---
عندك 6 سيرفرات وحصلت مشكلة. هتدخل على كل واحد بـ SSH وتعمل `grep`؟ Loki بيجمع اللوج كله، وتبحث فيه من Grafana جنب رسومات Prometheus.

## الفكرة اللي بتميزه

Elasticsearch بيعمل فهرس لكل كلمة، وده قوي بس غالي. Loki بيفهرس الـ **labels** بس، زي اسم الخدمة والبيئة، وبيخزن النص مضغوط. النتيجة أرخص بكتير، والتمن إن البحث محتاج تحدد الـ labels الأول.

## الأجزاء

- **Alloy:** جامع اللوج على كل سيرفر. ده اللي حل محل Promtail.
- **Loki:** التخزين والبحث.
- **Grafana:** الواجهة.

## شغّله

`compose.yaml`:

```yaml
services:
  loki:
    image: grafana/loki:3.4.2
    command: -config.file=/etc/loki/local-config.yaml
    volumes: ["loki:/loki"]

  alloy:
    image: grafana/alloy:v1.7.1
    command: run /etc/alloy/config.alloy
    volumes:
      - ./config.alloy:/etc/alloy/config.alloy:ro
      - /var/run/docker.sock:/var/run/docker.sock:ro

  grafana:
    image: grafana/grafana:11.5.2
    ports: ["127.0.0.1:3000:3000"]

volumes:
  loki:
```

`config.alloy`:

```text
discovery.docker "all" {
  host = "unix:///var/run/docker.sock"
}

discovery.relabel "names" {
  targets = discovery.docker.all.targets
  rule {
    source_labels = ["__meta_docker_container_label_com_docker_compose_service"]
    target_label  = "service"
  }
}

loki.source.docker "all" {
  host       = "unix:///var/run/docker.sock"
  targets    = discovery.relabel.names.output
  forward_to = [loki.write.local.receiver]
}

loki.write "local" {
  endpoint {
    url = "http://loki:3100/loki/api/v1/push"
  }
}
```

```bash
docker compose up -d
```

افتح Grafana، وضيف data source من نوع Loki بعنوان `http://loki:3100`.

> الـ docker.sock بيدي صلاحية كبيرة على السيرفر، حتى مع `:ro`. ما تفتحش Alloy لبره.

## ابحث بـ LogQL

```text
{service="api"}                              # all logs
{service="api"} |= "timeout"                 # contains
{service="api"} != "healthz"                 # exclude
{service="api"} |~ "timeout|refused"         # regex
{service="api"} | json | status >= 500       # parsed JSON
```

وحوّل اللوج لأرقام:

```text
sum by (service) (count_over_time({service=~".+"} |= "ERROR" [5m]))
```

وده تقدر تعمل عليه alert.

## أهم قاعدة: labels قليلة

كل مجموعة labels مختلفة بتعمل stream لوحده. كويس: `service` و `env` و `level`. وحش جدًا: `user_id` أو `request_id` أو IP. دول سيبهم جوه النص، وابحث بـ `|=`.

## مشاكل شائعة

- **مفيش لوج ظاهر:** شوف `docker compose logs alloy`، واتأكد من المدى الزمني فوق.
- **too many outstanding requests:** بحث على فترة كبيرة. ضيّق الوقت أو ضيف label.
- **entry too far behind:** سطور بتوقيت قديم. راجع ساعة السيرفر.
- **المساحة بتزيد:** حدد `retention_period` وفعّل الـ compactor.

على production، خلي التخزين على S3 بدل الديسك. وبالنسبة للـ metrics، كمّل بـ [Prometheus](/blog/prometheus-grafana-tutorial).
