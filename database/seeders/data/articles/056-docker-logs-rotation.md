---
slug: docker-logs-rotation
kind: lesson
tag: Docker
icon: container
title: لوج Docker ملا الديسك؟ حدد حجمه في دقيقتين
seo_title: تحديد حجم Docker logs و log rotation
excerpt: الإعداد الافتراضي ملوش حد. إزاي تظبط max-size و max-file، والفرق بين json-file و local، وقراية اللوج بفلاتر.
published_at: 2025-08-21
---
كل حاجة تطبيقك بيكتبها على الشاشة، Docker بيخزنها في ملف JSON على السيرفر. ومن غير إعداد، الملف ده ملوش حد أقصى. container واحد بيكتب كتير ممكن يملا الديسك في أيام.

## الحل للسيرفر كله

في `/etc/docker/daemon.json`:

```json
{
  "log-driver": "local",
  "log-opts": {
    "max-size": "20m",
    "max-file": "5"
  }
}
```

```bash
sudo systemctl restart docker
```

كده كل container ليه 100 ميجا بالكتير.

> الـ restart بيوقف الـ containers لحظات، فاختار وقته. والإعداد بيتطبق على الـ containers **الجديدة** بس. القديمة لازم تتعمل من أول، بـ `docker compose up -d --force-recreate` مثلًا.

## json-file ولا local؟

| | `json-file` | `local` |
|---|---|---|
| الافتراضي | أيوه | لأ |
| فيه حد للحجم من غير إعداد | لأ | أيوه |
| بيضغط القديم | اختياري | أيوه |
| أدوات بتقرا الملف مباشرة | أيوه | لأ |

لو عندك أداة زي Promtail أو Fluent Bit بتقرا الملفات من `/var/lib/docker/containers`، خليك على `json-file` وحط الحدود بس.

## لـ service واحدة في Compose

```yaml
services:
  api:
    image: my-api:1.4.0
    logging:
      driver: json-file
      options:
        max-size: "20m"
        max-file: "5"
```

## اتأكد إنه اتطبق

```bash
docker inspect api --format '{{.HostConfig.LogConfig}}'
```

## اقرا اللوج بذكاء

```bash
docker logs --since 10m api
docker logs --tail 100 -f api
docker logs api 2>&1 | grep -i error
docker compose logs -f --tail 50 api worker
```

`2>&1` مهمة، لأن معظم الأخطاء بتتكتب على stderr، ومن غيرها `grep` مش هيشوفها.

## عادات بتفرق

1. **اكتب على stdout، مش في ملف جوه الـ container.** الملف هيضيع مع الـ container ومحدش هيشوفه.
2. **JSON في كل سطر:** `{"level":"error","order":42,"msg":"payment failed"}` أسهل في البحث من جملة عادية.
3. **ما تسيبش DEBUG شغال على production.** ده أكتر سبب للحجم الكبير.
4. **ما تكتبش باسوردات أو tokens أو أرقام كروت** في اللوج.

## أكتر من سيرفر؟

`docker logs` بيوريك سيرفر واحد، ولو الـ container اتمسح لوجه راح معاه. وقتها جمّع اللوج في مكان واحد، زي ما في [درس Loki](/blog/loki-logs-tutorial).
