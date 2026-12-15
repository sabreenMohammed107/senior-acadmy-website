---
slug: systemd-service-file
kind: lesson
tag: Linux
icon: terminal
title: اعمل systemd service لتطبيقك: يشتغل مع السيرفر ويقوم لو وقع
seo_title: شرح systemd service file بالعربي
excerpt: ملف service كامل ومشروح: User و Restart و EnvironmentFile وحدود الموارد، وإزاي تعرف ليه الـ service مش راضية تقوم.
published_at: 2025-10-15
---
لو بتشغّل تطبيقك بـ `nohup` أو سايب terminal مفتوح، أول restart للسيرفر هيوقّفه. الطريقة الصح إن systemd هو اللي يشغّله ويراقبه.

## ملف الـ service

اعمل الملف `/etc/systemd/system/api.service`:

```ini
[Unit]
Description=Orders API
After=network-online.target
Wants=network-online.target

[Service]
User=api
WorkingDirectory=/opt/api
EnvironmentFile=/etc/api/api.env
ExecStart=/opt/api/venv/bin/gunicorn -b 127.0.0.1:8000 app:app
Restart=on-failure
RestartSec=5
MemoryMax=512M

[Install]
WantedBy=multi-user.target
```

وشغّله:

```bash
sudo systemctl daemon-reload
sudo systemctl enable --now api
systemctl status api
```

`enable` يعني يشتغل مع السيرفر، و `--now` يعني شغّله دلوقتي كمان.

## شرح أهم السطور

- **`User=api`:** ما تشغّلش التطبيق بـ root. اعمل user مخصوص بـ `sudo useradd --system --shell /usr/sbin/nologin api`.
- **`EnvironmentFile`:** الإعدادات والباسوردات في ملف لوحده بصلاحيات 600، مش جوه ملف الـ service اللي أي حد يقدر يقراه.
- **`ExecStart`:** لازم المسار الكامل. systemd مش بيقرا الـ `.bashrc` بتاعك ومش هيعرف الـ PATH.
- **`Restart=on-failure`:** لو وقع بـ error يقوم تاني. لو إنت وقّفته بنفسك يفضل واقف.

## الـ service مش راضية تقوم؟

```bash
systemctl status api
journalctl -u api -n 50 --no-pager
```

أشهر الأكواد:

| الكود | معناه |
|---|---|
| `status=203/EXEC` | مسار `ExecStart` غلط أو الملف مش executable |
| `status=217/USER` | الـ user مش موجود |
| `status=200/CHDIR` | الـ `WorkingDirectory` مش موجود |
| `start request repeated too quickly` | بيقع بسرعة، شوف اللوج للسبب الحقيقي |

بعد ما تصلح الحالة الأخيرة، امسح العداد بـ `sudo systemctl reset-failed api`.

## تأمين في سطور

ضيفهم تحت `[Service]`، وجرّب بعد كل سطر:

```ini
NoNewPrivileges=true
PrivateTmp=true
ProtectSystem=strict
ReadWritePaths=/var/lib/api
```

كده لو التطبيق اتخترق، مش هيقدر يكتب غير في فولدر واحد. والأمر `systemd-analyze security api` بيديك تقييم للـ service.

عشان تعدّل service جاية مع باكدج، استخدم `sudo systemctl edit nginx` بدل ما تعدّل الملف الأصلي، لأن التحديث الجاي هيكتب فوقه.

ولو الشغل بيتنفذ كل فترة مش على طول، شوف [cron ولا systemd timers](/blog/cron-vs-systemd-timers).
