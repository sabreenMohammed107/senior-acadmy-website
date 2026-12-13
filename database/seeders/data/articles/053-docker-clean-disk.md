---
slug: docker-clean-disk
kind: lesson
tag: Docker
icon: container
title: Docker واكل الديسك؟ إزاي تفضّي المساحة من غير ما تمسح الداتا
seo_title: تنضيف مساحة Docker: docker system prune
excerpt: الفرق بين أوامر prune، وإيه اللي آمن تمسحه، وتنضيف الـ build cache، وجدولة التنضيف على السيرفر.
published_at: 2026-07-02
---
كل build بيسيب layers قديمة، وكل deploy بيسيب image، ومفيش حاجة بتتمسح لوحدها. بعد كام شهر `/var/lib/docker` بيبقى أكبر حاجة على السيرفر.

## شوف الأول

```bash
docker system df
docker system df -v | head -40
```

هتعرف المشكلة في الـ images ولا الـ build cache ولا الـ volumes. كل واحد ليه أمر.

## الأوامر من الأأمن للأخطر

| الأمر | بيمسح إيه |
|---|---|
| `docker container prune` | الـ containers الواقفة |
| `docker image prune` | الـ images اللي من غير اسم |
| `docker builder prune` | الـ build cache |
| `docker image prune -a` | أي image مفيش container بيستخدمها |
| `docker system prune` | كل اللي فوق ما عدا `-a`، ومعاهم الشبكات |
| `docker system prune --volumes` | نفسه ومعاه volumes |

> الـ volumes فيها داتا: داتابيز وملفات مرفوعة. ما تستخدمش `--volumes` على production، ولو عملتها راجع `docker volume ls` الأول.

## امسح القديم بس

```bash
docker image prune -a --filter "until=168h"
docker builder prune --keep-storage 10GB
```

الأول بيسيب آخر أسبوع، فلسه تقدر ترجع لإصدار قريب بسرعة. والتاني بيسيب 10 جيجا من الـ cache، فالـ build الجاي ما يبقاش بطيء. في الإصدارات الأحدث من Docker ممكن تلاقي الاختيار ده اسمه اتغير، فراجع `docker builder prune --help`.

## اللوج: السبب المستخبي

`docker system df` ما بيحسبش لوج الـ containers. وده ممكن يبقى أكبر من كل اللي فوق:

```bash
sudo du -h /var/lib/docker/containers/*/*-json.log | sort -h | tail -5
```

فضّي ملف كبير من غير ما توقف الـ container:

```bash
sudo truncate -s 0 /var/lib/docker/containers/<id>/<id>-json.log
```

والحل الدايم في [تحديد حجم لوج Docker](/blog/docker-logs-rotation).

## جدولها

كل يوم أحد الفجر:

```text
0 4 * * 0 docker image prune -af --filter "until=168h" >> /var/log/docker-prune.log 2>&1
```

على أجهزة الـ CI نفّذها كل يوم، لأنها بتبني طول الوقت.

## ما تمسحش بإيدك

لا تعمل `rm -rf` جوه `/var/lib/docker/overlay2`. الفولدرات دي مرتبطة بقاعدة بيانات Docker، ومسحها بيخلي images وcontainers مكسورة. استخدم أوامر Docker بس.

## لسه المساحة مليانة؟

- الـ image نفسها كبيرة: [صغّرها](/blog/docker-image-size).
- السبب مش Docker أصلًا: ارجع لـ [حل No space left on device](/blog/linux-disk-full).
- محتاج مساحة أكبر فعلًا: انقل `data-root` لديسك تاني من `/etc/docker/daemon.json`.
