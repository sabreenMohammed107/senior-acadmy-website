---
slug: docker-build-cache
kind: lesson
tag: Docker
icon: container
title: سرّع Docker build: إزاي تستفيد من الـ cache صح
seo_title: تسريع Docker build باستخدام الـ cache
excerpt: ترتيب السطور في Dockerfile، و dockerignore، و cache mounts، وإزاي تحافظ على الـ cache في GitHub Actions.
published_at: 2026-03-01
---
لو كل تعديل في سطر كود بيخليك تستنى خمس دقايق، المشكلة غالبًا في ترتيب الـ Dockerfile مش في جهازك.

## إزاي الـ cache شغال؟

كل سطر في الـ Dockerfile بيعمل layer. لو السطر ونفس الملفات اللي داخله ما اتغيروش، Docker بيستخدم القديمة. **وأول ما سطر يتغير، كل اللي بعده بيتبني من جديد.**

يبقى القاعدة: اللي بيتغير قليل فوق، واللي بيتغير كتير تحت.

## الترتيب الغلط والصح

غلط، لأن أي تعديل في الكود بيعيد تسطيب المكتبات:

```dockerfile
COPY . .
RUN pip install -r requirements.txt
```

صح:

```dockerfile
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt
COPY . .
```

نفس الفكرة مع Node: انسخ `package.json` و `package-lock.json`، وبعدين `npm ci`، وبعدين باقي الكود.

## ملف .dockerignore

من غيره، أي تغيير في `.git` أو ملف لوج بيكسر الـ cache بتاع `COPY . .`:

```text
.git
node_modules
__pycache__
*.log
.env
```

وده كمان بيمنع إن ملف `.env` يتنسخ جوه الـ image بالغلط.

## cache mounts

لما مكتبة واحدة تتغير، بدل ما تنزّل الكل من الأول:

```dockerfile
# syntax=docker/dockerfile:1
RUN --mount=type=cache,target=/root/.cache/pip \
    pip install -r requirements.txt
```

الفولدر ده بيفضل موجود بين مرات الـ build، ومش بيدخل جوه الـ image. لاحظ إننا شيلنا `--no-cache-dir`، لأننا هنا عايزين الـ cache.

## في الـ CI

كل مرة بتشتغل على جهاز جديد فاضي، فالـ cache مش موجود. خزّنه:

```yaml
- uses: docker/setup-buildx-action@v3
- uses: docker/build-push-action@v6
  with:
    push: true
    tags: ghcr.io/org/api:${{ github.sha }}
    cache-from: type=gha
    cache-to: type=gha,mode=max
```

`mode=max` بتخزن كل الـ stages، مش الأخيرة بس.

## اعرف إيه اللي بيكسر الـ cache

```bash
docker build --progress=plain . 2>&1 | grep -E "CACHED|DONE"
```

أول سطر مش `CACHED` هو المتهم. الأسباب المعتادة:

- `ARG` بيتغير كل مرة، زي رقم الـ commit، ومكتوب فوق. انقله لآخر الملف.
- `COPY . .` بدري زيادة.
- الـ base image اتحدثت.

## إمتى ما تستخدمش الـ cache؟

`RUN apt-get update && apt-get install` ممكن يفضل متخزن شهور ومعاه ثغرات قديمة. اعمل build نضيف كل أسبوع:

```bash
docker build --no-cache --pull -t my-api .
```

وبعد السرعة، شوف [تصغير حجم الـ image](/blog/docker-image-size).
