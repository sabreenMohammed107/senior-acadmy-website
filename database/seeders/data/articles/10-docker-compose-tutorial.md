---
slug: docker-compose-tutorial
kind: lesson
tag: Docker
icon: container
title: درس Docker Compose: شغّل تطبيق وداتابيز و Redis بأمر واحد
seo_title: شرح Docker Compose بالعربي بمثال كامل
excerpt: ملف compose.yaml كامل ومشروح سطر بسطر: services و networks و volumes و healthcheck وملف env، مع حل أشهر المشاكل.
published_at: 2026-01-16
---
لو تطبيقك محتاج داتابيز و cache، هتلاقي نفسك بتكتب تلات أوامر `docker run` طويلة وتنساهم. Docker Compose بيحط كل ده في ملف واحد، والفريق كله يشغّل نفس البيئة بأمر واحد.

محتاج تكون فاهم [أساسيات Docker](/blog/docker-tutorial) الأول.

## شكل المشروع

![تطبيق متصل بداتابيز PostgreSQL و Redis عن طريق Docker Compose](/assets/blog/diagrams/docker-compose-tutorial.webp)

عندنا تلات services: الـ `api` اللي إنت كاتبه، و `db` وهي PostgreSQL، و `cache` وهي Redis. الـ `api` بس هو اللي مفتوح لجهازك.

## ملف compose.yaml كامل

```yaml
services:
  api:
    build: .
    ports:
      - "8000:8000"
    environment:
      DATABASE_URL: postgresql://app:${DB_PASSWORD}@db:5432/app
      REDIS_URL: redis://cache:6379/0
    depends_on:
      db:
        condition: service_healthy
      cache:
        condition: service_started
    restart: unless-stopped

  db:
    image: postgres:17
    environment:
      POSTGRES_USER: app
      POSTGRES_PASSWORD: ${DB_PASSWORD}
      POSTGRES_DB: app
    volumes:
      - pgdata:/var/lib/postgresql/data
    healthcheck:
      test: ["CMD-SHELL", "pg_isready -U app -d app"]
      interval: 5s
      timeout: 3s
      retries: 10

  cache:
    image: redis:8-alpine

volumes:
  pgdata:
```

وملف `.env` جنبه، وما يترفعش على Git:

```text
DB_PASSWORD=local-only-password
```

## شرح أهم السطور

- **`db:5432` في الـ URL:** اسم الـ service هو نفسه الـ hostname. Compose بيعمل شبكة داخلية و DNS لوحده، فما تستخدمش `localhost` بين الـ containers.
- **مفيش `ports` عند `db`:** الـ `api` يقدر يوصلها من جوه الشبكة، ومحتاجتش تفتحها لبره.
- **`healthcheck` مع `service_healthy`:** من غيرهم الـ `api` ممكن يبدأ قبل ما الداتابيز تبقى جاهزة ويقع.
- **`volumes`:** بياناتك بتفضل موجودة بعد `docker compose down`.

## الأوامر اللي هتستخدمها

| الأمر | بيعمل إيه |
|---|---|
| `docker compose up -d --build` | يبني ويشغّل الكل في الخلفية |
| `docker compose ps` | حالة كل service |
| `docker compose logs -f api` | يتابع لوج service واحدة |
| `docker compose exec db psql -U app` | يدخل الداتابيز |
| `docker compose down` | يوقف ويمسح الـ containers |
| `docker compose config` | يطبع الملف النهائي بعد المتغيرات |

> `docker compose down -v` بيمسح الـ volumes كمان، يعني الداتابيز كلها.

الأمر القديم `docker-compose` بالشرطة وقف. استخدم `docker compose` بمسافة. وسطر `version:` في أول الملف مبقاش ليه لازمة.

## تعديل الكود من غير build كل مرة

في التطوير تقدر تخلي Compose ينقل تعديلاتك أول بأول:

```yaml
services:
  api:
    develop:
      watch:
        - action: sync+restart
          path: .
          target: /app
        - action: rebuild
          path: requirements.txt
```

وشغّله بـ `docker compose watch`.

## ملف للتطوير وملف للـ production

خلي الأساس في `compose.yaml`، والفروق في ملف تاني:

```bash
docker compose -f compose.yaml -f compose.prod.yaml up -d
```

في ملف الـ production شيل الـ bind mounts، وحط image برقم نسخة بدل `build`، وحدد الموارد.

## أشهر المشاكل

- **could not translate host name "db":** الـ services مش على نفس الشبكة، أو الاسم مكتوب غلط.
- **connection refused في أول ثواني:** ناقص healthcheck.
- **غيّرت الباسورد والداتابيز لسه رافضة:** الـ volume القديم اتعمل بالباسورد القديم. في بيئة تطوير بس، امسحه وابدأ من جديد.

## أسئلة شائعة

### ينفع Compose في production؟

على سيرفر واحد وتطبيق صغير، أيوه وناس كتير بتعمل كده. لما تحتاج أكتر من سيرفر، و scaling وتحديث من غير توقف، ده وقت [Kubernetes](/blog/kubernetes-tutorial).

### الفرق بين Compose و Dockerfile؟

الـ Dockerfile بيوصف إزاي تبني image واحدة. Compose بيوصف إزاي تشغّل كذا container مع بعض.
