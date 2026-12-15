---
slug: cron-vs-systemd-timers
kind: lesson
tag: Linux
icon: terminal
title: شرح cron و systemd timers: جدول مهامك من غير ما تقف في السر
seo_title: شرح cron jobs و systemd timers بالعربي
excerpt: إزاي تكتب crontab صح، وليه الـ script بيشتغل معاك ومش بيشتغل في cron، وإمتى systemd timer يبقى أحسن.
published_at: 2025-12-31
---
أي حاجة بتتكرر، زي backup كل يوم أو تنضيف ملفات كل أسبوع، المفروض السيرفر يعملها لوحده. عندك أداتين: `cron` القديم البسيط، و `systemd timers`.

## cron في دقيقة

```bash
crontab -e     # edit
crontab -l     # list
```

الخمس خانات بالترتيب: دقيقة، ساعة، يوم في الشهر، شهر، يوم في الأسبوع.

| السطر | المعنى |
|---|---|
| `0 3 * * *` | كل يوم الساعة 3 الفجر |
| `*/5 * * * *` | كل 5 دقايق |
| `0 9 * * 0` | كل يوم أحد الساعة 9 |
| `0 0 1 * *` | أول كل شهر |
| `@reboot` | مع كل تشغيل للسيرفر |

## ليه الـ script شغال معايا ومش شغال في cron؟

دي أشهر مشكلة، وليها أربع أسباب:

1. **الـ PATH مختلف:** cron بيشتغل بـ PATH قصير جدًا. اكتب المسارات كاملة، أو حط `PATH=` في أول الـ crontab.
2. **الفولدر مختلف:** cron بيبدأ من الـ home. اعمل `cd` في أول الـ script.
3. **علامة %:** في crontab معناها سطر جديد. لازم تكتبها `\%`، وده بيكسر `date +%F`.
4. **مفيش حد شايف الـ error:** وجّه الخرج لملف.

السطر الكويس بيبقى كده:

```text
0 3 * * * flock -n /tmp/backup.lock /opt/backup.sh >> /var/log/backup.log 2>&1
```

`flock` بيمنع إن نسختين يشتغلوا مع بعض لو المرة اللي فاتت لسه ما خلصتش.

## نفس الشغل بـ systemd timer

ملفين. الأول `/etc/systemd/system/backup.service`:

```ini
[Service]
Type=oneshot
ExecStart=/opt/backup.sh
```

والتاني `/etc/systemd/system/backup.timer`:

```ini
[Timer]
OnCalendar=*-*-* 03:00:00
Persistent=true
RandomizedDelaySec=5m

[Install]
WantedBy=timers.target
```

```bash
sudo systemctl daemon-reload
sudo systemctl enable --now backup.timer
systemctl list-timers
```

## إمتى تختار إيه؟

| محتاج | الأنسب |
|---|---|
| سطر بسيط وسريع | cron |
| لوج جاهز في `journalctl` | timer |
| لو السيرفر كان مقفول، يعوّض الميعاد | timer مع `Persistent=true` |
| حد للـ CPU والذاكرة | timer |
| يشتغل على أي Linux قديم | cron |

## أهم نصيحة

المهمة المجدولة اللي بتفشل في صمت أخطر من اللي مش موجودة. خلي الـ script يبعت إشارة لما ينجح، وخد alert لو الإشارة ما وصلتش. وجرّب ترجّع الـ backup فعلًا، لأن backup ما اتجربش كأنه مش موجود.

لو هتكتب الـ script نفسه، ابدأ من [درس Bash scripting](/blog/bash-scripting-tutorial).
