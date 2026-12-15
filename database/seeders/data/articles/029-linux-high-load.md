---
slug: linux-high-load
kind: lesson
tag: Linux
icon: terminal
title: السيرفر بطيء؟ إزاي تقرا load average وتلاقي السبب في 5 دقايق
seo_title: شرح load average وتشخيص بطء سيرفر Linux
excerpt: خطوات مرتبة لتشخيص بطء سيرفر Linux: هل المشكلة في CPU ولا الذاكرة ولا الديسك، والأمر المناسب لكل حالة.
published_at: 2025-08-26
---
حد كلمك وقالك "الموقع بطيء". قبل ما تعمل restart، خد خمس دقايق واعرف السبب، لأن الـ restart بيمسح الدليل والمشكلة هترجع.

## الخطوة 1: load average

```bash
uptime
nproc
```

التلات أرقام هم متوسط آخر دقيقة و 5 و 15 دقيقة. الرقم هو عدد الـ processes اللي شغالة أو مستنية دورها، فلازم تقارنه بعدد الـ cores:

- 4 cores و load بـ 4: مشغول بالكامل بس ماشي.
- 4 cores و load بـ 12: فيه طابور.
- 12.4 ثم 8.1 ثم 3.0: المشكلة لسه بادئة وبتزيد.

في Linux الـ load بيحسب كمان اللي مستني الديسك، فممكن يبقى عالي والـ CPU فاضي.

## الخطوة 2: CPU ولا ديسك ولا ذاكرة؟

```bash
vmstat 1 5
```

| العمود | لو عالي |
|---|---|
| `us` | تطبيق بيستهلك CPU |
| `sy` | شغل كتير في الـ kernel |
| `wa` | مستني الديسك |
| `st` | الـ VM مش واخدة نصيبها من السيرفر الأصلي |
| `si` و `so` | بيستخدم swap، يعني الذاكرة خلصت |

## الخطوة 3: لاقي الـ process

**لو CPU:**

```bash
ps aux --sort=-%cpu | head
```

**لو ذاكرة:**

```bash
free -h
ps aux --sort=-%mem | head
```

بص على `available` مش `free`. الـ Linux بيستخدم الذاكرة الفاضية كـ cache للملفات، وده طبيعي وبيرجّعها لما حد يحتاجها.

**لو ديسك:**

```bash
iostat -x 1      # package: sysstat
sudo iotop -o
```

لو `%util` قريب من 100 و `await` عالي، الديسك هو عنق الزجاجة.

## الخطوة 4: إيه اللي اتغير؟

أغلب المشاكل ليها سبب من آخر ساعة:

```bash
journalctl --since "1 hour ago" -p err
last reboot | head -3
```

واسأل: كان فيه deploy؟ cron job اشتغل؟ الزيارات زادت؟

## أسباب بتتكرر

- **backup بيشتغل في وقت الذروة:** انقله للفجر وشغّله بـ `nice` و `ionice`.
- **query من غير index:** الـ CPU عالي عند الداتابيز، والحل في الـ query مش في سيرفر أكبر.
- **`st` عالي على الكلاود:** instance من نوع burstable خلص الـ credits بتاعته.
- **الذاكرة خلصت:** التفاصيل في [شرح OOM Killer](/blog/linux-oom-killer).

بعد ما تحلها، سجّل القياسات باستمرار بـ [Prometheus و Grafana](/blog/prometheus-grafana-tutorial)، عشان المرة الجاية تشوف المشكلة قبل ما حد يكلمك.
