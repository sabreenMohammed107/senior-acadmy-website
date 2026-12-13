---
slug: docker-healthcheck
kind: lesson
tag: Docker
icon: container
title: شرح Docker HEALTHCHECK: الـ container شغال بس التطبيق واقف؟
seo_title: شرح Docker HEALTHCHECK بالعربي
excerpt: إزاي تكتب healthcheck مفيد، ومعنى كل رقم فيه، وإيه اللي المفروض endpoint الصحة يفحصه وإيه اللي لأ.
published_at: 2026-08-09
---
`docker ps` بيقول `Up 3 hours`، والموقع مش بيفتح. لأن `Up` معناها إن الـ process موجودة، مش إنها بترد. الـ healthcheck بيسأل التطبيق فعلًا.

## في الـ Dockerfile

```dockerfile
HEALTHCHECK --interval=30s --timeout=3s --start-period=20s --retries=3 \
  CMD curl -fsS http://localhost:8000/health || exit 1
```

| الاختيار | المعنى |
|---|---|
| `interval` | كل قد إيه يسأل |
| `timeout` | يستنى الرد قد إيه |
| `start-period` | فترة سماح وقت التشغيل |
| `retries` | كام فشل ورا بعض قبل `unhealthy` |

لو الـ image مفيهاش `curl`، استخدم لغة التطبيق نفسها:

```dockerfile
HEALTHCHECK CMD python -c "import urllib.request as u; u.urlopen('http://localhost:8000/health', timeout=2)"
```

## في Compose

```yaml
services:
  db:
    image: postgres:17
    healthcheck:
      test: ["CMD-SHELL", "pg_isready -U app"]
      interval: 5s
      timeout: 3s
      retries: 10
  api:
    build: .
    depends_on:
      db:
        condition: service_healthy
```

كده الـ `api` مش هيبدأ غير لما الداتابيز تبقى جاهزة تستقبل اتصالات.

أوامر جاهزة: Redis بـ `redis-cli ping`، و MySQL بـ `mysqladmin ping -h localhost`.

## إيه اللي /health يفحصه؟

خليه بسيط وسريع. أشهر غلطة إنه يفحص الداتابيز وكل خدمة خارجية. لو الداتابيز وقعت دقيقة، كل نسخ التطبيق هتبقى unhealthy مع بعض، ولو فيه نظام بيعمل restart تلقائي، هيعمل restart لتطبيقات سليمة ويزود الحمل على الداتابيز وهي بتقوم.

- **هل الـ process بترد؟** ده للـ healthcheck.
- **هل هي جاهزة لطلبات؟** ده بيتفحص لوحده، وفي Kubernetes اسمه readiness.

## Docker هيعمل restart لوحده؟

لأ، ودي مفاجأة لناس كتير. Docker لوحده بيكتب `unhealthy` وبس. الـ `--restart` بيشتغل لما الـ process تموت، مش لما تبقى unhealthy. اللي بيتصرف هو:

- **Docker Swarm:** بيستبدل الـ container.
- **Compose:** بيستخدمه في ترتيب التشغيل بس.
- **Kubernetes:** بيتجاهل `HEALTHCHECK` تمامًا، وعنده [probes](/blog/k8s-probes) خاصة بيه.

## شوف سبب الفشل

```bash
docker inspect api --format '{{range .State.Health.Log}}{{.ExitCode}} {{.Output}}{{end}}'
```

الأمر ده بيوريك خرج آخر 5 محاولات.

ولو الفحص بيفشل والتطبيق شغال من بره، اتأكد إن البورت هو **الداخلي** مش اللي بعد `-p`، لأن الأمر بيتنفذ جوه الـ container.
