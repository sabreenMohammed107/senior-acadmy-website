---
slug: alertmanager-tutorial
kind: lesson
tag: Monitoring
icon: chart
title: درس Alertmanager: تنبيهات مفيدة على Slack من غير إزعاج
seo_title: شرح Alertmanager و Prometheus alerts
excerpt: كتابة alert rules صح، وتوجيهها حسب الخطورة، وتجميعها وإسكاتها، وإزاي تختبرها قبل ما تحتاجها.
published_at: 2026-05-07
---
الفريق اللي بيجيله 200 تنبيه في اليوم بيبطل يقراهم، والمهم بيعدّي وسطهم. الهدف مش تنبيهات أكتر، الهدف إن كل تنبيه يستاهل حد يقوم.

## مين بيعمل إيه؟

- **Prometheus:** بيحسب الشرط، ويقول "فيه مشكلة".
- **Alertmanager:** بيجمع ويوجّه ويسكّت ويبعت.

## اكتب القاعدة

`rules.yml`:

```yaml
groups:
  - name: api
    rules:
      - alert: HighErrorRate
        expr: |
          sum by (service) (rate(http_requests_total{status=~"5.."}[5m]))
            / sum by (service) (rate(http_requests_total[5m])) > 0.05
        for: 5m
        labels:
          severity: critical
        annotations:
          summary: "{{ $labels.service }}: {{ $value | humanizePercentage }} errors"
          runbook: "https://wiki.example.com/runbooks/http-5xx"
```

`for: 5m` معناها لازم الشرط يفضل صح 5 دقايق. دي لوحدها بتشيل نص الإزعاج.

وافحص الملف:

```bash
promtool check rules rules.yml
```

## وجّه التنبيهات

`alertmanager.yml`:

```yaml
route:
  receiver: slack
  group_by: [alertname, service]
  group_wait: 30s
  group_interval: 5m
  repeat_interval: 4h
  routes:
    - matchers: [severity="critical"]
      receiver: oncall

receivers:
  - name: slack
    slack_configs:
      - api_url_file: /etc/alertmanager/slack_url
        channel: "#alerts"
        send_resolved: true
        title: "{{ .Status | toUpper }}: {{ .CommonLabels.alertname }}"
        text: "{{ range .Alerts }}{{ .Annotations.summary }}\n{{ end }}"
  - name: oncall
    pagerduty_configs:
      - routing_key_file: /etc/alertmanager/pd_key

inhibit_rules:
  - source_matchers: [alertname="NodeDown"]
    target_matchers: [severity="warning"]
    equal: [instance]
```

- `group_by`: عشرين pod وقعوا مع بعض يبقوا رسالة واحدة.
- `inhibit_rules`: السيرفر وقع؟ ما تبعتش كمان إن الـ CPU بتاعه مش بيرد.
- الأسرار في ملفات، مش جوه الإعداد.

## جرّب

```bash
amtool check-config alertmanager.yml
amtool alert add TestAlert severity=critical service=demo --alertmanager.url=http://localhost:9093
```

وقت الصيانة، اسكت اللي عارف إنه هيحصل:

```bash
amtool silence add service=checkout --duration=1h --comment="db upgrade" --alertmanager.url=http://localhost:9093
```

## إيه اللي يستاهل يصحّي حد؟

اسأل: المستخدم حاسس بحاجة؟ وفيه حاجة لازم تتعمل دلوقتي؟

| نبّه | ما تنبهش |
|---|---|
| نسبة الأخطاء عالية | CPU عند 80% |
| الرد بطيء للمستخدمين | pod واحدة عملت restart |
| الديسك هيخلص بعد ساعات | الديسك 70% |
| الـ backup ما اشتغلش من يوم | backup خد وقت أطول |

اللي في العمود التاني مكانه dashboard، أو Slack من غير صوت.

## مين يراقب المراقب؟

لو Prometheus نفسه وقع، مفيش تنبيهات خالص، وهتفتكر إن كله تمام. اعمل alert بيشتغل **دايمًا** (`expr: vector(1)`)، وابعته لخدمة خارجية تنبهك لو بطّل يوصل.

وعشان تختار أرقام ليها معنى بدل 5% عشوائية، ابدأ من [SLO و error budget](/blog/sre-slo).
