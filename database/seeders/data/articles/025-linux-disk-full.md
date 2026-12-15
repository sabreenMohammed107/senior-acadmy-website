---
slug: linux-disk-full
kind: lesson
tag: Linux
icon: terminal
title: حل مشكلة No space left on device في Linux خطوة بخطوة
seo_title: حل مشكلة No space left on device في Linux
excerpt: الديسك اتملى والسيرفر وقف؟ إزاي تلاقي اللي واكل المساحة، وتفضّيها بأمان، وليه df و du بيطلعوا أرقام مختلفة.
published_at: 2026-07-28
---
الرسالة `No space left on device` بتوقّف كل حاجة: الداتابيز مش بتكتب، والـ deploy بيفشل، وممكن ما تعرفش تعمل login أصلًا. قبل ما تمسح أي حاجة، اعرف الأول إيه اللي اتملى.

## الخطوة 1: مساحة ولا inodes؟

```bash
df -h     # space
df -i     # inodes
```

لو `df -h` بيقول 100% يبقى المساحة خلصت. لو المساحة فاضية و `df -i` هو اللي 100%، يبقى عندك ملايين الملفات الصغيرة، وغالبًا دي sessions أو cache محدش بيمسحها.

## الخطوة 2: مين واكل المساحة؟

```bash
sudo du -xh --max-depth=1 / 2>/dev/null | sort -h | tail
sudo du -xh --max-depth=1 /var 2>/dev/null | sort -h | tail
```

انزل فولدر فولدر لحد ما توصل للكبير. `-x` بتخلي `du` يفضل في نفس الديسك وما يدخلش على mounts تانية.

ولو عايز أكبر الملفات على طول:

```bash
sudo find / -xdev -type f -size +500M -exec ls -lh {} \; 2>/dev/null
```

## الخطوة 3: فضّي بأمان

| المكان | الأمر |
|---|---|
| لوج systemd | `sudo journalctl --vacuum-size=500M` |
| باكدجات Ubuntu المحفوظة | `sudo apt clean` |
| kernels قديمة | `sudo apt autoremove` |
| Docker | `docker system df` وبعدها `docker system prune` |

لو ملف لوج كبير و service لسه بتكتب فيه، ما تعملش `rm`. فضّيه وهو مكانه:

```bash
sudo truncate -s 0 /var/log/myapp/app.log
```

## ليه df بيقول مليان و du بيقول لأ؟

لأن فيه ملف اتمسح بس process لسه فاتحاه، فالمساحة لسه محجوزة. الأمر ده بيلاقيه:

```bash
sudo lsof +L1
```

اعمل restart للـ service اللي ماسكة الملف، والمساحة هترجع في لحظتها.

## إزاي ما تتكررش؟

1. ظبط `logrotate` لأي تطبيق بيكتب لوج في ملف.
2. حط حد للـ journal: `SystemMaxUse=1G` في `/etc/systemd/journald.conf`.
3. اعمل alert عند 80%، مش عند 100%.
4. خلي الداتا على ديسك منفصل عن النظام، فلو اتملى السيرفر يفضل شغال.

لو السيرفر على الكلاود أو بيستخدم LVM، ممكن تكبّر الديسك من غير downtime. شوف [شرح LVM](/blog/lvm-extend-disk).
