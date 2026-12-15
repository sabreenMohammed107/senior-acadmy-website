---
slug: docker-volumes-vs-bind-mounts
kind: article
tag: Docker
icon: container
title: الفرق بين Docker volumes و bind mounts وإمتى تستخدم كل واحد
seo_title: الفرق بين Docker volumes و bind mounts
excerpt: فين بتتخزن داتا الـ container، وإزاي تاخد منها backup، وتحل مشكلة Permission denied على الملفات.
published_at: 2026-12-01
---
أي ملف بيتكتب جوه الـ container بيضيع لما الـ container يتمسح. عشان الداتا تعيش، لازم تتخزن بره. وعندك طريقتين أساسيتين.

## الفرق

| | Volume | Bind mount |
|---|---|---|
| المكان | Docker بيختاره ويديره | مسار إنت بتحدده على السيرفر |
| الشكل | `-v pgdata:/data` | `-v /srv/data:/data` |
| مناسب لـ | الداتابيز وداتا production | الكود وإنت بتطوّر، وملفات الإعدادات |
| على Mac و Windows | سريع | أبطأ |
| لو المصدر مش موجود | بيتعمل ويتملى من الـ image | فولدر فاضي بيغطي اللي في الـ image |

آخر سطر ده بيفسر مشكلة مشهورة: عملت `-v ./app:/app` فاختفت `node_modules` اللي اتعملت وقت الـ build. الـ bind mount غطّى الفولدر كله.

الحل إنك تحافظ على الفولدر ده في volume لوحده:

```bash
docker run -v ./app:/app -v /app/node_modules my-app
```

## القاعدة

- داتا مهمة: volume باسم.
- كود بتعدله: bind mount.
- ملف إعداد: bind mount للقراية بس، بإضافة `:ro`.
- ملفات مؤقتة أو حساسة: `--tmpfs /tmp`، وبتفضل في الذاكرة بس.

## backup للـ volume

```bash
docker run --rm -v pgdata:/data:ro -v "$PWD":/backup alpine \
  tar czf /backup/pgdata.tgz -C /data .
```

والرجوع:

```bash
docker run --rm -v pgdata:/data -v "$PWD":/backup alpine \
  tar xzf /backup/pgdata.tgz -C /data
```

> لو ده volume داتابيز، وقّف الـ container الأول، أو الأحسن استخدم `pg_dump`. نسخ ملفات داتابيز شغالة بيدي نسخة ممكن ما تفتحش.

## Permission denied

الأرقام هي اللي بتتقارن مش الأسماء. لو التطبيق شغال بـ user رقمه 1000 والفولدر على السيرفر ملك root:

```bash
sudo chown -R 1000:1000 /srv/data
```

أو شغّل الـ container برقمك: `--user "$(id -u):$(id -g)"`.

وعلى توزيعات Red Hat ضيف `:Z` عشان SELinux: `-v /srv/data:/data:Z`.

## نضّف بحذر

```bash
docker volume ls -f dangling=true
docker volume rm old_data
```

`docker volume prune` بتمسح الـ volumes اللي من غير اسم ومحدش مستخدمها، ومع `--all` بتمسح اللي ليها اسم كمان. راجع القايمة قبل ما توافق.

## أسئلة شائعة

### الـ volumes بتتشارك بين سيرفرين؟

لأ، كل volume على السيرفر بتاعه. لو محتاج كده، استخدم تخزين شبكة زي NFS أو EFS، أو روح لـ [Kubernetes persistent volumes](/blog/kubernetes-persistent-volumes).

### أحط الداتابيز في Docker على production؟

ممكن، بس إنت المسؤول عن الـ backup والتحديث. لو على الكلاود، خدمة زي [RDS](/blog/aws-rds-guide) بتشيل عنك ده.
