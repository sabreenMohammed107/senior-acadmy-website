---
slug: aws-rds-guide
kind: article
tag: AWS
icon: cloud
title: شرح AWS RDS: إزاي تشغّل داتابيز production من غير مفاجآت
seo_title: شرح AWS RDS بالعربي: Multi-AZ و backup
excerpt: الفرق بين Multi-AZ و Read Replica، وإعدادات الـ backup والأمان، وحل مشاكل الاتصال والمساحة.
published_at: 2026-10-20
---
ممكن تسطّب PostgreSQL على EC2 بنفسك، وهتبقى مسؤول عن الـ backup والتحديث والـ failover الساعة 3 الفجر. RDS بياخد عنك ده، ويسيبلك الـ queries.

## Multi-AZ ولا Read Replica؟

أكتر سؤال بيتلخبط فيه الناس:

| | Multi-AZ | Read Replica |
|---|---|---|
| الهدف | تفضل شغال لو AZ وقعت | توزع القراية |
| النسخ | متزامن | متأخر شوية |
| تقدر تقرا منها | لأ في الإعداد العادي | أيوه |
| لو الأساسية وقعت | بيحوّل لوحده | لازم ترقّيها بنفسك |

ولاحظ: ولا واحدة فيهم backup. لو حد عمل `DROP TABLE`، هيتنفذ على النسختين.

## إعدادات production

```hcl
resource "aws_db_instance" "main" {
  identifier     = "shop"
  engine         = "postgres"
  engine_version = "17"
  instance_class = "db.t4g.medium"

  allocated_storage     = 50
  max_allocated_storage = 200
  storage_type          = "gp3"
  storage_encrypted     = true

  username                    = "app"
  manage_master_user_password = true

  multi_az                = true
  backup_retention_period = 14
  deletion_protection     = true
  publicly_accessible     = false

  db_subnet_group_name      = aws_db_subnet_group.private.name
  vpc_security_group_ids    = [aws_security_group.db.id]
  final_snapshot_identifier = "shop-final"
}
```

- `max_allocated_storage`: المساحة تكبر لوحدها قبل ما تخلص.
- `manage_master_user_password`: الباسورد في Secrets Manager ومش في الـ state.
- التشفير لازم من الأول. بعد كده محتاج snapshot ورجوع.

## الرجوع بالوقت

```bash
aws rds restore-db-instance-to-point-in-time \
  --source-db-instance-identifier shop \
  --target-db-instance-identifier shop-restore \
  --restore-time 2025-06-01T09:55:00Z
```

بيعمل داتابيز **جديدة** بعنوان جديد، مش بيرجّع فوق القديمة. جرّبها مرة قبل ما تحتاجها، واحسب خدت قد إيه. دي الـ RTO الحقيقية بتاعتك.

## مش عارف تتصل؟

1. من جهازك مباشرة؟ المفروض ما ينفعش، لأنها خاصة. ادخل عن طريق SSM:

```bash
aws ssm start-session --target i-0abc123 \
  --document-name AWS-StartPortForwardingSessionToRemoteHost \
  --parameters '{"host":["shop.xyz.eu-west-1.rds.amazonaws.com"],"portNumber":["5432"],"localPortNumber":["5432"]}'
```

2. من التطبيق؟ [Security Group](/blog/security-group-vs-nacl) الداتابيز تسمح لمجموعة التطبيق.

## too many connections

كل نسخة من التطبيق بتفتح pool. 20 نسخة في 20 اتصال يساوي 400. قلل الـ pool، أو حط PgBouncer أو RDS Proxy في النص.

## راقب التلاتة دول

- `FreeStorageSpace`: لو خلصت، الداتابيز بتقف.
- `DatabaseConnections`: قبل ما توصل للحد.
- `CPUCreditBalance`: على أنواع `t`، لو خلص هتبطأ فجأة.

واعمل alerts ليهم من [CloudWatch](/blog/aws-cloudwatch-alarms). وفعّل Performance Insights، بيوريك أبطأ query في ثواني.
