---
slug: curl-for-devops
kind: lesson
tag: Linux
icon: terminal
title: شرح curl لمهندس DevOps: اختبر أي API وشخّص أي مشكلة
seo_title: شرح أمر curl بأمثلة عملية
excerpt: إزاي تبعت JSON و token، وتقيس وقت كل مرحلة في الطلب، وتختبر سيرفر معين قبل ما تغيّر الـ DNS.
published_at: 2026-07-07
---
المتصفح بيخبي عنك تفاصيل كتير. `curl` بيوريك الطلب زي ما هو، وموجود على كل سيرفر و container تقريبًا، فبيبقى أول أداة لما حد يقول "الـ API مش شغال".

## الأساسي

```bash
curl https://api.example.com/health
curl -i https://api.example.com/health     # with headers
curl -I https://example.com                # headers only
curl -L http://example.com                 # follow redirects
curl -v https://example.com                # everything
```

## ابعت بيانات

```bash
curl -X POST https://api.example.com/orders \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer $TOKEN" \
  -d '{"item": 42, "qty": 2}'
```

مع `-d` الـ method بيبقى POST لوحده. وحط الـ token في متغير، ما تكتبوش في الأمر، لأنه هيتسجل في الـ history.

## قيس فين البطء

```bash
curl -sS -o /dev/null https://example.com -w '
dns:      %{time_namelookup}
connect:  %{time_connect}
tls:      %{time_appconnect}
ttfb:     %{time_starttransfer}
total:    %{time_total}
'
```

الأرقام تراكمية. اقراها كده:

| الفرق الكبير عند | المشكلة في |
|---|---|
| `dns` | الـ DNS |
| `connect` | الشبكة أو المسافة |
| `tls` | التشفير |
| `ttfb` | التطبيق نفسه بطيء |
| `total` | حجم الرد أو سرعة النت |

## اختبر سيرفر قبل ما تغيّر الـ DNS

نقلت الموقع لسيرفر جديد وعايز تجربه بنفس الدومين:

```bash
curl --resolve example.com:443:203.0.113.50 https://example.com/
```

كده curl هيروح للسيرفر الجديد، بنفس الـ Host ونفس الشهادة، ومحدش غيرك هيتأثر.

## في الـ scripts

من غير الاختيارات دي، curl بيرجع نجاح حتى لو السيرفر رد 500:

```bash
curl -fsS --max-time 10 --retry 3 --retry-delay 2 https://api.example.com/health
```

- `-f` بيفشل مع أكواد 400 و 500.
- `-sS` ساكت، بس بيطبع الأخطاء.
- `--max-time` عشان الـ pipeline ما يقفش على طلب معلق.

## أكواد الخروج

| الكود | المعنى |
|---|---|
| `6` | الدومين مش معروف |
| `7` | الاتصال اترفض |
| `22` | رد بخطأ HTTP، مع `-f` |
| `28` | timeout |
| `60` | مشكلة في الشهادة |

`-k` بتتجاهل مشكلة الشهادة، وتنفع للتشخيص بس. لو لقيتها في script شغال production، دي ثغرة محتاجة تتصلح.

لو `curl` جاوب من السيرفر نفسه وما جاوبش من بره، يبقى المشكلة شبكة. ابدأ من [أساسيات الشبكات](/blog/networking-for-devops).
