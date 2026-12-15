---
slug: rsync-backup
kind: lesson
tag: Linux
icon: terminal
title: شرح rsync: انقل ملفاتك واعمل backup بيبعت التغييرات بس
seo_title: شرح rsync ونقل الملفات والباك أب
excerpt: الفرق اللي بتعمله السلاش في آخر المسار، وإزاي تستخدم delete بأمان، و script لنسخ يومية من غير ما تاكل المساحة.
published_at: 2025-05-07
---
`scp` بينسخ كل حاجة من الأول كل مرة. `rsync` بيقارن وبيبعت اللي اتغير بس، ولو النت قطع يكمّل. عشان كده هو الأداة الأساسية للنقل والـ backup.

## الأمر الأساسي

```bash
rsync -avh --progress ./site/ ali@web1:/srv/site/
```

- `-a` بيحافظ على الصلاحيات والتواريخ والـ symlinks.
- `-v` بيوريك الملفات، و `-h` أحجام مفهومة.
- `-z` بيضغط، ومفيد على النت البطيء بس.

## السلاش اللي بتغيّر النتيجة

| المصدر | اللي هيحصل |
|---|---|
| `site/` | ينسخ **محتوى** الفولدر |
| `site` | ينسخ الفولدر نفسه، فيبقى `/srv/site/site` |

ده أكتر غلطة بتحصل. لو مش متأكد، جرّب بـ `-n`.

## جرّب قبل ما تنفذ

```bash
rsync -avhn --delete ./site/ web1:/srv/site/
```

`-n` بتوريك اللي هيحصل من غير ما تعمل حاجة. وده ضروري مع `--delete`، لأنها بتمسح من الناحية التانية أي حاجة مش عندك.

> لو المصدر فاضي لأي سبب، زي ديسك ما اتعملوش mount، `--delete` هتمسح الـ backup كله. حط حد: `--max-delete=100`.

## استثني ملفات

```bash
rsync -av --exclude='.git' --exclude='node_modules' --exclude='*.log' ./app/ web1:/srv/app/
```

## backup يومي من غير ما ياكل المساحة

الفكرة إن الملف اللي ما اتغيرش يبقى hard link للنسخة اللي فاتت. كل يوم شكله نسخة كاملة، بس بياخد مساحة الفرق بس:

```bash
#!/usr/bin/env bash
set -euo pipefail

src=/srv/data/
dest=/backup
today=$(date +%F)

mountpoint -q "$dest" || { echo "backup disk is not mounted"; exit 1; }

rsync -a --delete --link-dest="$dest/latest" "$src" "$dest/$today/"
ln -sfn "$dest/$today" "$dest/latest"

find "$dest" -mindepth 1 -maxdepth 1 -type d -mtime +30 -exec rm -rf {} +
```

`mountpoint` بتحميك من إنك تكتب على ديسك النظام لو ديسك الـ backup مش مركّب. ولو أول مرة تشغله، هيقولك إن `latest` مش موجود، وده عادي.

شغّله كل يوم بـ [cron أو timer](/blog/cron-vs-systemd-timers).

## حاجات rsync مش بيعملها

- **داتابيز شغالة:** نسخ ملفاتها وهي بتكتب بيدي نسخة خربانة. استخدم `pg_dump` أو `mysqldump` الأول، وبعدين انقل الملف.
- **نسخة بعيدة لوحدها مش كفاية:** القاعدة 3-2-1: تلات نسخ، على نوعين تخزين، وواحدة في مكان تاني.

## نقل موقع كبير بأقل توقف

1. انقل والموقع شغال. دي أطول مرة.
2. وقّف الكتابة على الموقع القديم.
3. شغّل نفس الأمر تاني. هياخد ثواني لأنه بيبعت الفرق.
4. حوّل الـ DNS.
