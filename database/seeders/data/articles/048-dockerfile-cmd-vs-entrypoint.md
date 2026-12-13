---
slug: dockerfile-cmd-vs-entrypoint
kind: article
tag: Docker
icon: container
title: الفرق بين CMD و ENTRYPOINT في Dockerfile بأمثلة تجربها
seo_title: الفرق بين CMD و ENTRYPOINT في Docker
excerpt: جدول يوضح النتيجة في كل حالة، وليه التطبيق بياخد 10 ثواني عشان يقفل، وإزاي تكتب entrypoint script صح.
published_at: 2025-06-10
---
الاتنين بيحددوا الأمر اللي الـ container بيبدأ بيه، وده اللي بيلخبط. الفرق في اللي بيحصل لما تكتب حاجة بعد اسم الـ image.

## الفكرة في سطرين

- **`CMD`:** القيمة الافتراضية. أي حاجة تكتبها بعد اسم الـ image بتستبدلها.
- **`ENTRYPOINT`:** الأمر الثابت. اللي بتكتبه بيتضاف عليه كـ arguments.

## جرّب بنفسك

| Dockerfile | `docker run img` | `docker run img ls` |
|---|---|---|
| `CMD ["python","app.py"]` | `python app.py` | `ls` |
| `ENTRYPOINT ["python","app.py"]` | `python app.py` | `python app.py ls` |
| `ENTRYPOINT ["python"]` مع `CMD ["app.py"]` | `python app.py` | `python ls` |

ولو محتاج تتخطى الـ ENTRYPOINT وتدخل تشوف إيه جوه:

```bash
docker run --rm -it --entrypoint sh img
```

## أختار إيه؟

- **تطبيق ويب أو API:** `CMD` كفاية وأسهل في التشخيص.
- **أداة command line:** `ENTRYPOINT` باسم الأداة، فـ `docker run mytool --help` تشتغل طبيعي.
- **محتاج تجهيز قبل التشغيل:** `ENTRYPOINT` لـ script، و `CMD` للتطبيق.

## استخدم الأقواس دايمًا

```dockerfile
CMD ["gunicorn", "app:app"]     # exec form
CMD gunicorn app:app            # shell form
```

في الشكل التاني الـ PID 1 بيبقى `sh` مش تطبيقك. لما تعمل `docker stop`، إشارة `SIGTERM` بتروح لـ `sh` وما بتوصلش للتطبيق. فبيستنى 10 ثواني وبعدين يتقتل بالقوة، والطلبات اللي في النص بتضيع.

لو كل `docker stop` عندك بياخد 10 ثواني بالظبط، ده السبب غالبًا.

لكن الأقواس مش بتفك المتغيرات. `CMD ["echo", "$PORT"]` هتطبع `$PORT` زي ما هي. لو محتاج متغير:

```dockerfile
CMD ["sh", "-c", "exec gunicorn -b 0.0.0.0:${PORT:-8000} app:app"]
```

`exec` هنا بتخلي gunicorn ياخد مكان `sh` ويبقى هو PID 1.

## entrypoint script

```bash
#!/bin/sh
set -e

if [ -n "$DB_PASSWORD_FILE" ]; then
  DB_PASSWORD=$(cat "$DB_PASSWORD_FILE")
  export DB_PASSWORD
fi

exec "$@"
```

```dockerfile
COPY entrypoint.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/entrypoint.sh
ENTRYPOINT ["entrypoint.sh"]
CMD ["gunicorn", "-b", "0.0.0.0:8000", "app:app"]
```

`exec "$@"` في الآخر هي أهم سطر: بتشغّل الـ `CMD` مكان الـ script.

## وفي Kubernetes؟

الأسماء مختلفة: `command` بتستبدل `ENTRYPOINT`، و `args` بتستبدل `CMD`. لو كتبت `command` بس، الـ `CMD` بتاع الـ image بيتلغي كمان.

لو الـ container بيقفل أول ما يبدأ، اقرا [معاني Docker exit codes](/blog/docker-exit-codes).
