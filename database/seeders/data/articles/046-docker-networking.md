---
slug: docker-networking
kind: lesson
tag: Docker
icon: container
title: شرح شبكات Docker: إزاي الـ containers تكلم بعض؟
seo_title: شرح Docker networking بالعربي
excerpt: الفرق بين bridge و host و none، وليه localhost مش شغالة بين الـ containers، وخطوات تشخيص أي مشكلة اتصال.
published_at: 2026-02-05
---
أكتر سؤال بيتسأل لما حد يبدأ Docker: "التطبيق مش شايف الداتابيز، مع إنها شغالة!". والسبب غالبًا كلمة واحدة: `localhost`.

## ليه localhost مش شغالة؟

كل container ليه شبكته الخاصة. `localhost` جوه الـ container معناها الـ container نفسه، مش جهازك ولا الـ container اللي جنبه.

الحل إنك تحطهم على شبكة واحدة، ويكلموا بعض بالاسم:

```bash
docker network create app
docker run -d --name db --network app -e POSTGRES_PASSWORD=dev postgres:17
docker run -d --name api --network app -p 8000:8000 my-api
```

والتطبيق يتصل بـ `db:5432`.

> الاتصال بالاسم شغال على الشبكات اللي إنت بتعملها بس. الشبكة الافتراضية `bridge` مفيهاش DNS بالأسماء، فما تعتمدش عليها.

## الأنواع

| النوع | إمتى |
|---|---|
| `bridge` | العادي: containers على نفس السيرفر |
| `host` | الـ container يستخدم شبكة السيرفر مباشرة، من غير عزل |
| `none` | من غير شبكة خالص |
| `overlay` | أكتر من سيرفر مع Docker Swarm |

## يعني إيه p 8080:80؟

`-p 8080:80` معناها: بورت 8080 على السيرفر بيوصل لبورت 80 جوه الـ container. محتاجها لو حد من **بره** Docker هيوصل. الـ containers مع بعض مش محتاجينها، وبيستخدموا البورت الداخلي.

أما `EXPOSE` في الـ Dockerfile فهي توثيق بس، ومش بتفتح حاجة.

عشان ما تفتحش البورت للإنترنت كله:

```bash
docker run -p 127.0.0.1:8080:80 nginx
```

## أوصل لحاجة شغالة على جهازي

من جوه الـ container استخدم `host.docker.internal`. على Linux لازم تضيفها بنفسك:

```bash
docker run --add-host=host.docker.internal:host-gateway my-api
```

والخدمة اللي على جهازك لازم تكون سامعة على عنوان الـ container يقدر يوصله، مش `127.0.0.1` بس.

## تشخيص بالترتيب

1. الاتنين على نفس الشبكة؟

```bash
docker network inspect app --format '{{range .Containers}}{{.Name}} {{end}}'
```

2. التطبيق سامع على `0.0.0.0`؟ لو سامع على `127.0.0.1` جوه الـ container، محدش هيوصله من بره، حتى مع `-p`.
3. جرّب من container فيه كل أدوات الشبكة:

```bash
docker run --rm -it --network app nicolaka/netshoot
# dig db
# nc -zv db 5432
```

4. الداتابيز لسه بتقوم؟ استنى الـ [healthcheck](/blog/docker-healthcheck) بتاعها.

مع [Docker Compose](/blog/docker-compose-tutorial) الشبكة بتتعمل لوحدها، وكل service بتكلم التانية باسمها.
