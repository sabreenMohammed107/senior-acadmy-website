---
slug: docker-exit-codes
kind: article
tag: Docker
icon: container
title: الـ container بيقفل لوحده؟ معاني Docker exit codes وحل كل واحد
seo_title: معاني Docker exit codes: 1 و 137 و 127
excerpt: يعني إيه Exit 0 و 1 و 125 و 126 و 127 و 137 و 139 و 143، والأوامر اللي بتوصلك للسبب بسرعة.
published_at: 2025-08-06
---
الـ container بيعيش طول ما الـ process الأساسية عايشة. لما تقف، بتسيب رقم بيقولك إزاي ماتت. اقراه قبل ما تجرب أي حاجة.

```bash
docker ps -a
docker logs --tail 100 api
docker inspect api --format '{{.State.ExitCode}} {{.State.OOMKilled}} {{.State.Error}}'
```

## الجدول

| الكود | المعنى | أول حاجة تشوفها |
|---|---|---|
| `0` | خلص شغله بنجاح | الأمر مش process دايمة |
| `1` | خطأ من التطبيق | `docker logs` |
| `125` | Docker نفسه فشل | اختيار غلط في `docker run` |
| `126` | الملف موجود ومش بيتنفذ | `chmod +x` |
| `127` | الأمر مش موجود | الاسم أو الـ PATH |
| `137` | اتقتل بـ SIGKILL | الذاكرة، أو `docker stop` طوّل |
| `139` | Segmentation fault | مكتبة native، أو معمارية مختلفة |
| `143` | اتقفل بـ SIGTERM | ده طبيعي مع `docker stop` |

الأرقام فوق 128 معناها إشارة: اطرح 128 وشوف رقم الإشارة. 137 ناقص 128 يساوي 9.

## Exit 0 وأنا مش عايزه يقفل

الأمر خلص. `docker run ubuntu` بيشغّل bash، وbash مالقاش terminal فخرج. شغّل process بتفضل شغالة في المقدمة. ولو شغّلت service في الخلفية، زي `service nginx start`، الـ container هيقفل فورًا. الصح: `nginx -g 'daemon off;'`.

## Exit 127

```text
exec: "gunicorn": executable file not found in $PATH
```

يا إما المكتبة ما اتسطبتش في الـ stage الأخيرة من الـ multi-stage build، يا إما الاسم غلط. ادخل وشوف:

```bash
docker run --rm -it --entrypoint sh my-api
```

ولو الرسالة `no such file or directory` والملف موجود قدامك، راجع حاجتين: أول سطر في الـ script بيشاور على shell مش موجودة (زي bash على alpine)، أو الملف محفوظ بنهايات سطور Windows. التانية حلها `dos2unix entrypoint.sh`.

## exec format error

الـ image مبنية لمعالج مختلف. بتحصل كتير لما تبني على Mac بمعالج Apple وتشغّل على سيرفر عادي:

```bash
docker buildx build --platform linux/amd64 -t my-api .
```

## Exit 137

لو `OOMKilled` بـ `true`، الذاكرة خلصت، والحل في [شرح OOM Killer](/blog/linux-oom-killer). لو `false`، فغالبًا حد عمل `docker stop` والتطبيق ما قفلش في 10 ثواني. السبب المعتاد إنه مش بيستقبل SIGTERM، والحل في [CMD و ENTRYPOINT](/blog/dockerfile-cmd-vs-entrypoint).

## خليه يقوم لوحده

```bash
docker run -d --restart unless-stopped my-api
```

بس ما تستخدمهاش تخبي مشكلة. container بيعمل restart كل دقيقة محتاج حد يقرا اللوج بتاعه.

في Kubernetes نفس الأكواد بتظهر جوه [CrashLoopBackOff](/blog/kubernetes-crashloopbackoff).
