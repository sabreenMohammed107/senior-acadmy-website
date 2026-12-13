---
slug: nginx-502-bad-gateway
kind: lesson
tag: Linux
icon: terminal
title: حل مشكلة 502 Bad Gateway و 504 في Nginx: السبب فين بالظبط؟
seo_title: حل مشكلة 502 Bad Gateway في Nginx
excerpt: اقرا سطر واحد في error.log واعرف السبب: التطبيق واقع، أو بورت غلط، أو صلاحيات socket، أو SELinux، أو timeout.
published_at: 2026-06-23
---
502 معناها إن Nginx شغال، بس اللي وراه مردّش صح. يعني Nginx هو الرسول، والمشكلة غالبًا في التطبيق. ما تضيعش وقت في إعدادات Nginx قبل ما تقرا اللوج.

## سطر واحد بيقولك السبب

```bash
sudo tail -f /var/log/nginx/error.log
```

| الرسالة | السبب |
|---|---|
| `(111: Connection refused)` | مفيش حد سامع على البورت ده |
| `(113: No route to host)` | شبكة أو firewall |
| `(13: Permission denied)` | SELinux أو صلاحيات الـ socket |
| `(2: No such file or directory)` | ملف الـ unix socket مش موجود |
| `upstream prematurely closed connection` | التطبيق قبل الطلب ومات في النص |
| `upstream timed out (110)` | التطبيق بطيء، وده بيطلع 504 |
| `upstream sent too big header` | الكوكيز أو الـ headers أكبر من الـ buffer |

## Connection refused

```bash
systemctl status api
ss -tlnp | grep 8000
curl -i http://127.0.0.1:8000/
```

1. لو التطبيق واقع، شوف `journalctl -u api -n 50`.
2. لو شغال على بورت تاني، صلّح `proxy_pass`.
3. لو Nginx جوه container، فـ `127.0.0.1` معناها الـ container نفسه. استخدم اسم الـ service بدلها، زي `http://api:8000`.
4. ولو التطبيق هو اللي جوه container، لازم يسمع على `0.0.0.0` مش `127.0.0.1`.

## Permission denied

على Red Hat و Rocky، SELinux بيمنع Nginx يفتح اتصالات:

```bash
sudo setsebool -P httpd_can_network_connect 1
```

ولو بتستخدم unix socket مع PHP-FPM، اتأكد إن الـ user بتاع Nginx ليه صلاحية عليه. في ملف الـ pool:

```ini
listen.owner = www-data
listen.group = www-data
```

## prematurely closed connection

التطبيق بيموت وهو بينفذ الطلب. الأسباب المعتادة: exception بيوقّع الـ process، أو [OOM Killer](/blog/linux-oom-killer) قتله، أو worker عدّى الـ timeout بتاعه واتقتل.

## 504 Gateway Timeout

التطبيق شغال بس أبطأ من `proxy_read_timeout` (الافتراضي 60 ثانية). تقدر تزود الرقم:

```nginx
proxy_read_timeout 120s;
```

بس ده مسكّن. طلب بياخد دقيقتين المفروض يتنفذ في الخلفية بـ queue، والمستخدم ياخد رد فوري. دوّر الأول على query بطيئة أو خدمة خارجية واقفة.

## too big header

```nginx
proxy_buffer_size 16k;
proxy_buffers 8 16k;
```

## 502 بتظهر ثواني مع كل deploy؟

لأن التطبيق بيقف قبل ما الجديد يقوم. الحل إن يبقى عندك نسختين ورا `upstream`، وتحدّث واحدة واحدة، أو تستخدم [blue-green أو canary](/blog/blue-green-vs-canary).
