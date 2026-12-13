---
slug: journalctl-logs
kind: lesson
tag: Linux
icon: terminal
title: شرح journalctl: اقرا لوج السيرفر زي المحترفين
seo_title: شرح journalctl وقراءة لوج Linux
excerpt: فلترة اللوج بالـ service والوقت ودرجة الخطورة، ولوج الـ boot اللي فات، وإزاي تتحكم في حجم الـ journal.
published_at: 2025-09-21
---
على أي Linux حديث، لوج الـ services كلها بيتجمع في مكان واحد اسمه الـ journal، و `journalctl` هو اللي بيقراه. لو شغلته من غير أي اختيارات هيغرقك، فالمهارة كلها في الفلترة.

## الفلاتر اللي هتستخدمها كل يوم

```bash
journalctl -u nginx                     # one service
journalctl -u nginx -f                  # follow live
journalctl -u nginx -n 100 --no-pager   # last 100 lines
journalctl -p err -b                    # errors since boot
journalctl --since "2 hours ago"
journalctl --since "09:00" --until "09:30"
```

وتقدر تجمعهم:

```bash
journalctl -u api -p warning --since today
```

كمان تقدر تتابع كذا service مع بعض، وده بيوريك الترتيب الحقيقي للأحداث:

```bash
journalctl -u nginx -u api -u postgresql -f
```

## درجات الخطورة

| الرقم | الاسم |
|---|---|
| `0` لحد `2` | emerg و alert و crit |
| `3` | err |
| `4` | warning |
| `6` | info |
| `7` | debug |

`-p err` معناها err واللي أخطر منها.

## السيرفر عمل restart لوحده، ليه؟

```bash
journalctl --list-boots
journalctl -b -1 -e
```

`-b -1` هي الفترة اللي قبل آخر boot، و `-e` بتنقلك للآخر، يعني آخر كلام السيرفر قبل ما يقع. لو الأمر قالك مفيش boots قديمة، يبقى الـ journal مش محفوظ على الديسك:

```bash
sudo mkdir -p /var/log/journal
sudo systemctl restart systemd-journald
```

## لوج الـ kernel

```bash
journalctl -k -b
```

هنا هتلاقي مشاكل الديسك والشبكة والـ [OOM Killer](/blog/linux-oom-killer).

## اطلّع تفاصيل أكتر

```bash
journalctl -u api -o json-pretty -n 1
journalctl -u api -o cat          # message only
```

`-o cat` مفيدة لو التطبيق بيكتب JSON وعايز تمرره على `jq`.

## الحجم

```bash
journalctl --disk-usage
sudo journalctl --vacuum-time=14d
```

وللحد الدايم، في `/etc/systemd/journald.conf`:

```ini
[Journal]
SystemMaxUse=1G
MaxRetentionSec=1month
```

## أسئلة شائعة

### مش شايف لوج كل الـ services؟

الـ user العادي بيشوف اللوج بتاعه بس. استخدم `sudo`، أو ضيف نفسك لجروب `systemd-journal`.

### nginx مش بيكتب في الـ journal؟

nginx و Apache بيكتبوا الزيارات في ملفات تحت `/var/log`. الـ journal هيوريك رسايل التشغيل بس. عشان الزيارات استخدم [grep و awk](/blog/grep-sed-awk).

### عندي 20 سيرفر، أدخل على كل واحد؟

لأ، ده وقت تجميع اللوج في مكان واحد. شوف [شرح Loki](/blog/loki-logs-tutorial).
