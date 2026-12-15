---
slug: database-migrations-ci-cd
kind: article
tag: CI/CD
icon: pipeline
title: Database migrations في CI/CD من غير ما توقّع production
seo_title: database migrations من غير downtime
excerpt: أسلوب expand و contract بمثال تغيير اسم عمود، وإمتى الـ migration تشتغل، والأوامر اللي بتقفل الجدول.
published_at: 2026-02-02
---
الكود بترجعه في ثواني. الداتابيز لأ. عشان كده معظم التوقفات الكبيرة وقت الـ deploy سببها سطر SQL، مش الكود.

## أصل المشكلة

وقت الـ deploy فيه نسختين من الكود شغالين على نفس الداتابيز: القديمة والجديدة. لو غيّرت اسم عمود في خطوة واحدة، واحدة منهم هتقع أكيد.

## الحل: وسّع وبعدين ضيّق

مثال: عايز تغيّر `name` لـ `full_name`.

| الإصدار | اللي بيحصل |
|---|---|
| 1 | ضيف العمود `full_name` ويقبل NULL |
| 2 | الكود يكتب في الاتنين، ويقرا من القديم |
| 3 | انقل الداتا القديمة على دفعات |
| 4 | الكود يقرا من الجديد |
| 5 | بعد ما تتأكد، امسح `name` |

شكلها خطوات كتير، بس في أي لحظة تقدر ترجع إصدار واحد من غير ما حاجة تقع.

## انقل الداتا على دفعات

```sql
UPDATE users SET full_name = name
WHERE id IN (
  SELECT id FROM users WHERE full_name IS NULL LIMIT 5000
);
```

كررها لحد ما تخلص. `UPDATE` واحدة على 20 مليون صف هتقفلهم كلهم لحد ما تنتهي.

## أوامر بتقفل الجدول

في PostgreSQL:

| بدل | اعمل |
|---|---|
| `CREATE INDEX` | `CREATE INDEX CONCURRENTLY` |
| `ADD COLUMN ... NOT NULL` من غير default | ضيفه nullable، واملاه، وبعدين القيد |
| `ADD CONSTRAINT ... CHECK` | `NOT VALID` وبعدها `VALIDATE CONSTRAINT` |
| `ALTER COLUMN TYPE` | عمود جديد وانقل الداتا |

وحط حد للانتظار، لأن migration مستنية lock بتوقّف كل اللي بعدها:

```sql
SET lock_timeout = '3s';
```

تفشل وتعيدها أحسن ما الموقع كله يقف مستنيها. في MySQL بص على `pt-online-schema-change` أو `gh-ost`.

## تشتغل إمتى؟

خطوة لوحدها **قبل** نشر الكود الجديد، ومرة واحدة بس:

```yaml
- name: Migrate
  run: kubectl create job "migrate-${GITHUB_SHA::7}" --from=cronjob/migrate
- name: Wait
  run: kubectl wait --for=condition=complete "job/migrate-${GITHUB_SHA::7}" --timeout=10m
- name: Deploy
  run: kubectl set image deploy/api api=$IMAGE
```

ما تحطهاش في أمر تشغيل التطبيق. لو عندك 5 نسخ، الخمسة هيشغلوها مع بعض.

## اختبرها بداتا حقيقية

الـ migration بتاخد ثانية على داتابيز التطوير اللي فيها 100 صف. جرّبها على نسخة بحجم production، وقيس الوقت.

## قبل ما تدوس

1. فيه backup، واتجرب الرجوع منه.
2. النسخة القديمة من الكود بتشتغل بعد الـ migration.
3. عارف هتعمل إيه لو وقفت في النص.
4. مفيش `DROP` في نفس الإصدار اللي بيشيل استخدام العمود.

الأسلوب ده شرط لأي [rolling أو canary أو blue-green](/blog/blue-green-vs-canary).
