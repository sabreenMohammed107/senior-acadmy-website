---
slug: grep-sed-awk
kind: lesson
tag: Linux
icon: terminal
title: درس grep و sed و awk: استخرج أي معلومة من أي لوج
seo_title: شرح grep و sed و awk بأمثلة عملية
excerpt: أمثلة حقيقية على لوج nginx: أكتر IP بيزورك، وعدد أخطاء 500، وتعديل ملفات الإعدادات من غير ما تفتحها.
published_at: 2026-04-23
---
تلات أدوات عمرهم أكبر من معظمنا، ولسه أسرع طريقة تجاوب سؤال من ملف لوج حجمه 2 جيجا. القاعدة: `grep` بيلاقي السطر، و `sed` بيعدّله، و `awk` بيشتغل على الأعمدة.

## grep: لاقي السطور

```bash
grep "ERROR" app.log
grep -i "timeout" app.log          # ignore case
grep -v "healthz" access.log       # exclude
grep -rn "DB_HOST" /etc/myapp/     # search a folder
grep -C 3 "Exception" app.log      # 3 lines around
grep -E "50[0-9]" access.log       # regex
```

`-C` هي اللي بتنقذك في الـ stack traces، لأن السبب غالبًا في السطور اللي قبل أو بعد.

## awk: اشتغل على الأعمدة

`awk` بيقسم كل سطر بالمسافات: `$1` أول عمود و `$NF` آخر عمود. في لوج nginx الافتراضي: `$1` هو الـ IP، و `$7` الصفحة، و `$9` كود الرد.

أكتر عشرة IPs:

```bash
awk '{print $1}' access.log | sort | uniq -c | sort -rn | head
```

عدد كل كود:

```bash
awk '{c[$9]++} END {for (k in c) print k, c[k]}' access.log
```

الصفحات اللي رجّعت 500:

```bash
awk '$9 == 500 {print $7}' access.log | sort | uniq -c | sort -rn
```

لو الفاصل مش مسافة، استخدم `-F`:

```bash
awk -F: '$3 >= 1000 {print $1}' /etc/passwd
```

## sed: عدّل من غير ما تفتح الملف

```bash
sed 's/localhost/db.internal/g' app.conf         # print only
sed -i.bak 's/localhost/db.internal/g' app.conf  # edit + backup
sed -n '100,120p' app.log                        # lines 100 to 120
sed '/^#/d; /^$/d' nginx.conf                    # drop comments
```

جرّب من غير `-i` الأول، ولما تتأكد من الخرج ضيفها. و `.bak` بتسيبلك نسخة من الأصل. على macOS الـ `-i` لازم بعدها قيمة، حتى لو فاضية: `-i ''`.

لو النص فيه `/` زي المسارات، غيّر الفاصل:

```bash
sed 's|/var/www|/srv/www|g' site.conf
```

## مثال كامل

السؤال: مين أكتر IPs جاب أخطاء 404 الساعة 2 الضهر؟

```bash
grep "10/Oct" access.log | grep ":14:" \
  | awk '$9 == 404 {print $1}' | sort | uniq -c | sort -rn | head -5
```

ابني الأمر واحدة واحدة، وشوف الخرج بعد كل `|`.

## إمتى ما تستخدمهمش؟

- **JSON:** استخدم `jq`. مثال: `jq -r '.items[].name' data.json`.
- **YAML:** استخدم `yq`. تعديل YAML بـ `sed` بيكسر المسافات.
- **أكتر من 3 شروط متداخلة:** اكتبها [Python](/blog/python-for-devops) وريّح اللي هيقراها بعدك.
