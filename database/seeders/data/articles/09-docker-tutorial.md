---
slug: docker-tutorial
kind: lesson
tag: Docker
icon: container
title: شرح Docker بالعربي للمبتدئين: من أول container لحد Dockerfile
seo_title: شرح Docker بالعربي للمبتدئين خطوة بخطوة
excerpt: درس Docker من الصفر: الفرق بين image و container و virtual machine، أهم الأوامر، وكتابة Dockerfile لتطبيق Python بخطوات واضحة.
published_at: 2026-12-13
---
"عندي شغال" أشهر جملة في تاريخ البرمجة. Docker بيحلها بإنه يحط التطبيق ومكتباته وإعدادات تشغيله في حزمة واحدة، تشتغل بنفس الشكل على جهازك وعلى السيرفر.

## يعني إيه image و container؟

- **Image:** قالب جاهز وثابت، فيه نظام ملفات التطبيق وكل اللي محتاجه.
- **Container:** نسخة شغالة من القالب ده. تقدر تشغّل عشرة من نفس الـ image.
- **Registry:** المخزن اللي بترفع عليه الـ images، زي Docker Hub أو Amazon ECR.

شبّهها بوصفة وأكلة: الوصفة واحدة، وتقدر تطبخ منها كذا طبق.

## الفرق بين Docker و virtual machine

![مقارنة بين الـ virtual machine والـ container في طبقات التشغيل](/assets/blog/diagrams/docker-tutorial.webp)

| | Virtual Machine | Container |
|---|---|---|
| فيه نظام تشغيل كامل | أيوه | لأ، بيشارك kernel الجهاز |
| وقت التشغيل | عشرات الثواني أو دقايق | ثواني أو أقل |
| الحجم | بالجيجا | بالميجا غالبًا |
| العزل | أقوى | كويس، بس على نفس الـ kernel |

الاتنين بيشتغلوا مع بعض: أغلب الـ containers في الشركات شغالة جوه VMs على الـ Cloud.

## أول container

بعد ما تنزّل [Docker Desktop أو Docker Engine](https://docs.docker.com/get-started/get-docker/):

```bash
docker run -d --name web -p 8080:80 nginx
docker ps
curl -I http://localhost:8080
docker logs web
docker exec -it web sh     # a shell inside the container
docker stop web && docker rm web
```

`-p 8080:80` معناها: port 8080 على جهازي يوصل لـ port 80 جوه الـ container. الشمال جهازك، واليمين الـ container.

## اكتب Dockerfile لتطبيقك

ملف `app.py`:

```python
from flask import Flask

app = Flask(__name__)

@app.get("/")
def home():
    return {"message": "Hello from Docker"}
```

وملف `requirements.txt` فيه سطرين: `flask` و `gunicorn`. والـ `Dockerfile`:

```dockerfile
FROM python:3.13-slim
WORKDIR /app

# dependencies first: this layer is cached until requirements.txt changes
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

COPY . .
RUN useradd --create-home appuser
USER appuser

EXPOSE 8000
CMD ["gunicorn", "--bind", "0.0.0.0:8000", "app:app"]
```

```bash
docker build -t myapp:1.0 .
docker run -d -p 8000:8000 --name myapp myapp:1.0
curl http://localhost:8000
```

تلات قرارات مهمة هنا: نسخنا ملف المكتبات قبل الكود عشان الـ cache، وشغّلنا بـ user عادي مش root، والتطبيق بيسمع على `0.0.0.0` عشان يتشاف من بره.

ضيف ملف `.dockerignore` فيه `.git` و `.env` و `__pycache__`، عشان ما يدخلوش الـ image.

## البيانات بتروح فين؟

لما تمسح الـ container، أي حاجة كتبها جواه بتتمسح. عشان تحافظ عليها استخدم volume:

```bash
docker volume create pgdata
docker run -d --name db -e POSTGRES_PASSWORD=devonly \
  -v pgdata:/var/lib/postgresql/data postgres:17
```

## أوامر التنضيف

```bash
docker system df          # what uses the disk
docker container prune    # delete stopped containers
docker image prune        # delete dangling images
```

> ما تستخدمش `docker system prune -a --volumes` على سيرفر شغال من غير ما تفهمه. بيمسح images و volumes ممكن تكون محتاجها.

## أشهر المشاكل وحلها

- **الـ container بيقفل فورًا:** `docker logs NAME`. الـ process الرئيسي وقع أو خلص.
- **الصفحة مش بتفتح:** اتأكد من `-p`، ومن إن التطبيق سامع على `0.0.0.0`.
- **port is already allocated:** فيه حاجة تانية على نفس الـ port. غيّر الرقم الشمال.
- **التعديل مش ظاهر:** عملت build جديد؟ الـ image ثابتة ومش بتشوف تعديلاتك لوحدها.

## أسئلة شائعة

### أستخدم latest ولا رقم نسخة؟

رقم محدد دايمًا في الشغل. `latest` ممكن تتغير من غير ما تاخد بالك، ومش هتعرف ترجع لنفس النسخة.

### Docker هو Kubernetes؟

لأ. Docker بيبني ويشغّل containers على جهاز واحد، و [Kubernetes](/blog/kubernetes-tutorial) بيديرها على مجموعة أجهزة.

كمّل بـ [Docker Compose](/blog/docker-compose-tutorial) عشان تشغّل تطبيق وداتابيز بأمر واحد، وبعدها [صغّر الـ image](/blog/docker-image-size).
