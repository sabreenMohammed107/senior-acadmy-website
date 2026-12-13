---
slug: linux-file-permissions
kind: lesson
tag: Linux
icon: lock
title: شرح صلاحيات الملفات في Linux: chmod و chown من غير تخمين
seo_title: شرح chmod و chown وصلاحيات Linux بالعربي
excerpt: افهم rwx والأرقام 755 و644 و600، وإزاي تحل Permission denied من غير chmod 777، مع أمثلة على SSH و Nginx و Docker.
published_at: 2025-12-10
---
رسالة `Permission denied` هتقابلك من أول يوم. الحل السريع المنتشر هو `chmod 777`، وده بيفتح الملف لكل الناس على السيرفر. بعد الدرس ده هتعرف تحلها صح في أقل من دقيقة.

## اقرا السطر ده الأول

```bash
$ ls -l deploy.sh
-rwxr-x--- 1 ali devops 412 Dec 10 09:12 deploy.sh
```

![تقسيم صلاحيات الملف في Linux إلى المالك والجروب والباقي](/assets/blog/diagrams/linux-file-permissions.webp)

- أول حرف نوع الملف: `-` ملف عادي، و `d` فولدر، و `l` لينك.
- `rwx` للمالك وهو `ali`: يقرا ويعدّل ويشغّل.
- `r-x` لأعضاء جروب `devops`: يقروا ويشغّلوا.
- `---` لكل الباقي: ولا حاجة.

## الأرقام 755 و644 جاية منين؟

كل حرف ليه قيمة: القراءة `r` بـ 4، والكتابة `w` بـ 2، والتنفيذ `x` بـ 1. اجمع لكل فئة:

| الرقم | الصلاحية | مناسب لـ |
|---|---|---|
| `755` | `rwxr-xr-x` | scripts والفولدرات العامة |
| `644` | `rw-r--r--` | ملفات إعدادات وصفحات ويب |
| `640` | `rw-r-----` | إعدادات يقراها جروب معين |
| `600` | `rw-------` | مفاتيح SSH والـ secrets |
| `700` | `rwx------` | فولدر خاص زي `~/.ssh` |

## الأوامر: chmod و chown

```bash
chmod 750 deploy.sh              # by number
chmod u+x deploy.sh              # add execute for the owner only
chmod -R g+rX /srv/app           # group reads all; X = execute on folders only
sudo chown ali:devops deploy.sh  # change owner and group
sudo chown -R www-data:www-data /var/www/site
```

الـ `X` الكبيرة مهمة في الأوامر الـ recursive: بتدي صلاحية الدخول للفولدرات من غير ما تخلي كل الملفات قابلة للتنفيذ.

## الصلاحيات على الفولدر معناها مختلف

- `r` تشوف أسماء الملفات.
- `w` تضيف وتمسح ملفات، حتى لو مش بتاعتك.
- `x` تدخل الفولدر وتوصل للي جواه.

ممكن الملف نفسه مسموح للكل، وبرضه يطلع `Permission denied` لأن فولدر أعلى منه مفيهوش `x`. الأمر ده بيوريك الطريق كله:

```bash
namei -l /srv/app/config/app.env
```

## إزاي تحل Permission denied صح

1. مين اللي بيحاول؟ `id` ليك، و `ps aux | grep nginx` للـ service.
2. الصلاحيات إيه على الطريق كله؟ `namei -l`.
3. غيّر الملكية أو الجروب بدل ما تفتح للكل.
4. لو كله مظبوط على توزيعة Red Hat، شوف SELinux بـ `ls -Z` و `ausearch -m avc -ts recent`.

مثال: عايز فريق كامل يعدّل في فولدر واحد:

```bash
sudo groupadd webteam
sudo usermod -aG webteam ali       # log out and in to apply
sudo chgrp -R webteam /srv/site
sudo chmod -R g+rwX /srv/site
sudo chmod g+s /srv/site           # new files keep the group
```

آخر سطر اسمه setgid، ومن غيره كل ملف جديد هيبقى بجروب اللي عمله، والمشكلة ترجع تاني يوم.

## أمثلة من الشغل

**SSH رافض المفتاح:** لو الملف مفتوح لغيرك هتلاقي `UNPROTECTED PRIVATE KEY FILE`. الحل:

```bash
chmod 700 ~/.ssh && chmod 600 ~/.ssh/id_ed25519
```

**Docker volume:** الـ container شغال بـ user رقمه 1000، والفولدر على السيرفر ملك root. الأرقام هي اللي بتتقارن مش الأسماء، فاعمل `sudo chown -R 1000:1000 ./data`.

## ليه 777 فكرة وحشة؟

لأن أي process على السيرفر، حتى لو اتخترق تطبيق تاني خالص، هيقدر يعدّل ملفاتك ويحط كود فيها. ولو لقيت 777 حلّت المشكلة، ده معناه إن السبب صلاحيات، فارجع واعرف مين محتاج إيه بالظبط.

## أسئلة شائعة

### إيه هو umask؟

القيمة اللي بتتخصم من صلاحيات أي ملف جديد. مع `022` الملفات بتتعمل 644 والفولدرات 755.

### الفرق بين sudo و su؟

`sudo` بينفذ أمر واحد بصلاحيات أعلى وبيتسجل باسمك. `su` بيفتح جلسة كاملة بـ user تاني. في الشغل استخدم `sudo`.

الخطوة الجاية: حوّل الأوامر دي لأتمتة في [درس Bash scripting](/blog/bash-scripting-tutorial).
