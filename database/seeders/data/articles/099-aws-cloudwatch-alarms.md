---
slug: aws-cloudwatch-alarms
kind: lesson
tag: AWS
icon: cloud
title: شرح CloudWatch: alarms بتصحّيك للمهم بس، ولوج تقدر تبحث فيه
seo_title: شرح AWS CloudWatch alarms و logs
excerpt: اعمل alarm يوصلك على الإيميل أو Slack، وابحث في اللوج بـ Logs Insights، واعرف ليه الذاكرة مش ظاهرة.
published_at: 2025-10-03
---
CloudWatch بيجمع أرقام كل خدمات AWS لوحده. المشكلة مش في الداتا، المشكلة إن محدش بيبص عليها غير بعد ما العميل يشتكي.

## الأجزاء

- **Metrics:** أرقام على الوقت، زي CPU.
- **Logs:** النصوص.
- **Alarms:** رقم عدّى حد، ابعت تنبيه.
- **Dashboards:** الرسومات.

## فين الذاكرة والديسك؟

مش موجودين لـ EC2 افتراضيًا، لأن AWS شايفة السيرفر من بره. محتاج CloudWatch agent جواه:

```bash
sudo /opt/aws/amazon-cloudwatch-agent/bin/amazon-cloudwatch-agent-config-wizard
```

والـ role بتاعة السيرفر محتاجة `CloudWatchAgentServerPolicy`.

## alarm كامل

```hcl
resource "aws_sns_topic" "alerts" {
  name = "prod-alerts"
}

resource "aws_sns_topic_subscription" "mail" {
  topic_arn = aws_sns_topic.alerts.arn
  protocol  = "email"
  endpoint  = "oncall@example.com"
}

resource "aws_cloudwatch_metric_alarm" "alb_5xx" {
  alarm_name          = "shop-5xx"
  namespace           = "AWS/ApplicationELB"
  metric_name         = "HTTPCode_Target_5XX_Count"
  dimensions          = { LoadBalancer = aws_lb.main.arn_suffix }
  statistic           = "Sum"
  period              = 60
  evaluation_periods  = 5
  datapoints_to_alarm = 3
  threshold           = 20
  comparison_operator = "GreaterThanThreshold"
  treat_missing_data  = "notBreaching"
  alarm_actions       = [aws_sns_topic.alerts.arn]
  ok_actions          = [aws_sns_topic.alerts.arn]
}
```

- `3 من 5`: ثلاث دقايق من آخر خمسة، عشان قفزة واحدة ما تصحيش حد.
- `treat_missing_data`: مفيش أخطاء يعني مفيش داتا أصلًا، وده كويس.
- لازم توافق على الإيميل اللي هيوصلك من SNS، وإلا مش هيبعت حاجة.

## alarms تبدأ بيها

| المورد | المقياس |
|---|---|
| ALB | أخطاء 5xx، وعدد الـ targets السليمة |
| RDS | المساحة الفاضية، وعدد الاتصالات |
| SQS | عمر أقدم رسالة |
| Lambda | Errors و Throttles |
| الحساب | الفاتورة |

CPU عالي لوحده مش مشكلة. نبّه على اللي المستخدم بيحس بيه.

## ابحث في اللوج

Logs Insights:

```text
fields @timestamp, @message
| filter @message like /ERROR/
| sort @timestamp desc
| limit 50
```

ولو اللوج JSON، الحقول بتبقى جاهزة:

```text
filter status >= 500
| stats count() as n, avg(duration_ms) by path
| sort n desc
```

ومن الـ terminal:

```bash
aws logs tail /ecs/api --follow --since 10m
```

## التكلفة

بتدفع على اللوج اللي بيدخل أكتر من التخزين. ما تبعتش DEBUG من production، وحط retention لكل log group. ده بند دايم في [مراجعة الفاتورة](/blog/aws-cost-optimization).

## CloudWatch ولا Prometheus؟

لو شغلك كله على خدمات AWS المُدارة، CloudWatch كفاية. لو عندك Kubernetes ومقاييس تطبيقات كتير، [Prometheus و Grafana](/blog/prometheus-grafana-tutorial) أرخص وأقوى في البحث. وكتير بيستخدموا الاتنين، و Grafana بتقرا منهم.
