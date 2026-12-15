---
slug: linux-find-command
kind: lesson
tag: Linux
icon: terminal
title: شرح أمر find و xargs: لاقي الملفات ونفّذ عليها أي حاجة
seo_title: شرح أمر find في Linux بأمثلة
excerpt: بحث بالاسم والحجم والتاريخ والصلاحيات، ومسح اللوج القديم بأمان، والفرق بين exec و xargs.
published_at: 2025-11-18
---
`ls` بيوريك فولدر. `find` بيدوّر في الشجرة كلها بأي شرط: اسم أو حجم أو عمر أو صاحب، وينفذ أمر على كل نتيجة.

## الشكل الأساسي

```bash
find /etc -name "nginx.conf"
find . -iname "*.JPG"              # ignore case
find /srv -type d -name "cache"    # folders only
find . -maxdepth 2 -name "*.md"
```

حط النمط بين علامتين تنصيص دايمًا، عشان الـ shell ما يفكش `*` قبل ما `find` يشوفها.

## بالحجم والوقت

```bash
find / -xdev -type f -size +500M
find /var/log -type f -mtime +30    # older than 30 days
find /etc -type f -mmin -60         # changed in the last hour
```

آخر أمر مفيد جدًا في المشاكل: "إيه ملفات الإعدادات اللي اتغيرت آخر ساعة؟"

| الرمز | المعنى |
|---|---|
| `+30` | أكتر من 30 |
| `-30` | أقل من 30 |
| `30` | 30 بالظبط |

## بالصلاحيات والمالك

```bash
find /srv -perm -o+w -type f        # writable by anyone
find /srv -nouser                   # owner was deleted
find / -xdev -perm -4000 -type f    # SUID files
```

التلاتة دول بداية كويسة لأي مراجعة أمان على سيرفر استلمته من حد.

## نفّذ على النتايج

```bash
find . -name "*.sh" -exec chmod +x {} +
```

`{}` هي اسم الملف. و `+` بتجمع الملفات في أمر واحد، وده أسرع بكتير من `\;` اللي بتشغّل أمر لكل ملف.

ومع `xargs` تقدر تشغّل على التوازي:

```bash
find . -name "*.png" -print0 | xargs -0 -P 4 -n 1 optipng
```

`-print0` مع `-0` ضروريين لو أسماء الملفات فيها مسافات. من غيرهم ملف اسمه `my file.png` هيتقرا كملفين.

## مسح اللوج القديم بأمان

شوف الأول:

```bash
find /var/log/myapp -name "*.log" -type f -mtime +30
```

راجع القايمة، وبعدين ضيف `-delete` في الآخر:

```bash
find /var/log/myapp -name "*.log" -type f -mtime +30 -delete
```

> `-delete` لازم تبقى آخر حاجة. لو كتبتها قبل `-name` هتمسح كل اللي في الفولدر قبل ما الشرط يتطبق.

## بيطلع Permission denied كتير؟

ارمي الأخطاء بعيد عن النتايج: `find / -name "x.conf" 2>/dev/null`. أو شغّله بـ `sudo` لو محتاج تشوف كل حاجة.

لو بتدوّر جوه محتوى الملفات مش أساميها، يبقى إنت محتاج [grep](/blog/grep-sed-awk).
