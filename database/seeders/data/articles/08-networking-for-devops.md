---
slug: networking-for-devops
kind: lesson
tag: Linux
icon: globe
title: أساسيات الشبكات لمهندس DevOps: IP و DNS و Ports و Load Balancer
seo_title: أساسيات الشبكات لمهندس DevOps بالعربي
excerpt: اللي محتاجه فعلًا من الشبكات عشان تشتغل DevOps: CIDR و DNS و TCP والـ ports و TLS والـ load balancer، وإزاي تشخّص أي مشكلة اتصال.
published_at: 2025-07-08
---
مش محتاج CCNA عشان تشتغل DevOps، بس محتاج تفهم الطلب بيمشي إزاي من المتصفح لحد الداتابيز. معظم رسائل `connection refused` و `timeout` بتتحل بالمعلومات اللي في الدرس ده.

## رحلة الطلب

![رحلة طلب HTTP من المتصفح إلى DNS ثم load balancer ثم التطبيق والداتابيز](/assets/blog/diagrams/networking-for-devops.webp)

1. المتصفح بيسأل DNS: الاسم ده عنوانه إيه؟
2. بيفتح TCP connection على العنوان وعلى port 443.
3. بيتفق على التشفير (TLS) ويتأكد من الشهادة.
4. الـ load balancer بيستقبل الطلب ويختار سيرفر سليم.
5. التطبيق بيكلم الداتابيز على الشبكة الداخلية ويرد.

لما حاجة تقع، اسأل: وقفت عند أنهي خطوة؟

## IP و CIDR من غير رعب

العنوان `10.0.1.25/24` معناه إن أول 24 bit بتوصف الشبكة، والباقي للأجهزة.

| CIDR | عدد العناوين | استخدام شائع |
|---|---|---|
| `/32` | 1 | جهاز واحد في firewall rule |
| `/28` | 16 | subnet صغيرة |
| `/24` | 256 | subnet عادية |
| `/16` | 65,536 | VPC كاملة |
| `0.0.0.0/0` | الكل | أي حد على الإنترنت |

كل ما الرقم بعد `/` يكبر، الشبكة تصغر. والعناوين الخاصة اللي مش بتظهر على الإنترنت هي `10.0.0.0/8` و `172.16.0.0/12` و `192.168.0.0/16`.

> لما تصمم VPC، ما تكررش نفس الـ range في كل بيئة. لو احتجت توصلهم ببعض بعدين، التداخل هيبقى مشكلة كبيرة.

## الـ ports اللي هتشوفها كل يوم

| Port | الخدمة |
|---|---|
| 22 | SSH |
| 53 | DNS |
| `80 / 443` | HTTP / HTTPS |
| `3306 / 5432` | MySQL / PostgreSQL |
| 6379 | Redis |
| 6443 | Kubernetes API |
| `9090 / 3000` | Prometheus / Grafana |

الـ ports بتاعت الداتابيز ما تتفتحش للإنترنت أبدًا. افتحها للتطبيق بس.

## DNS: السبب المشهور لكل حاجة

- **A** اسم لعنوان IPv4، و **AAAA** لـ IPv6.
- **CNAME** اسم بيشاور على اسم تاني.
- **MX** للبريد، و **TXT** لإثبات الملكية والحماية.
- **TTL** مدة الاحتفاظ بالإجابة. قلّله قبل أي نقل بيوم.

```bash
dig +short seniorsteps.net
dig seniorsteps.net @8.8.8.8      # ask another resolver
```

لو نتيجة الـ resolvers مختلفة، غالبًا التغيير لسه بينتشر.

## connection refused ولا timeout؟

دي معلومة بتوفر ساعات:

- **Connection refused:** وصلت للسيرفر، بس مفيش حد سامع على الـ port. دوّر على الـ service نفسها.
- **Timeout:** محدش رد خالص. دوّر على firewall أو security group أو routing.
- **502 Bad Gateway:** الـ proxy شغال، والتطبيق اللي وراه لأ.
- **504 Gateway Timeout:** التطبيق موجود بس اتأخر في الرد.

## تشخيص الاتصال بالترتيب

```bash
dig +short api.example.com              # 1. does the name resolve
nc -zv api.example.com 443              # 2. is the port open
curl -v https://api.example.com/health  # 3. TLS and HTTP
ss -tulpn | grep 8080                   # 4. on the server: is the app listening
```

خد بالك من الأمر الأخير: لو لقيت `127.0.0.1:8080`، التطبيق سامع لنفسه بس، ومحدش بره هيوصله. لازم يسمع على `0.0.0.0`. دي مشكلة رقم واحد لما حد يحط تطبيقه في [Docker](/blog/docker-tutorial) لأول مرة.

## Load balancer و reverse proxy

الـ **reverse proxy** زي Nginx بيقف قدام التطبيق: بيستقبل HTTPS، ويوجّه الطلبات، ويخبّي السيرفر الداخلي. الـ **load balancer** بيعمل نفس الفكرة على أكتر من نسخة، وبيبعد النسخة اللي الـ health check بتاعها فاشل.

- **Layer 4** بيوجّه حسب الـ IP والـ port، وسريع.
- **Layer 7** بيفهم HTTP، فيقدر يوجّه حسب المسار أو اسم الدومين.

```nginx
upstream app {
    server 10.0.1.10:8080;
    server 10.0.1.11:8080;
}
server {
    listen 80;
    location / {
        proxy_pass http://app;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
```

## أسئلة شائعة

### محتاج أذاكر OSI model؟

افهم الفكرة: الشبكة (IP)، وبعدين النقل (TCP)، وبعدين التطبيق (HTTP). ده اللي بيخليك تشخّص بالترتيب، والباقي تفاصيل.

### الفرق بين TCP و UDP؟

TCP بيتأكد إن كل حاجة وصلت وبالترتيب، زي مواقع الويب. UDP أسرع ومن غير تأكيد، زي DNS والمكالمات.

هتلاقي نفس المفاهيم دي في [خدمات AWS](/blog/aws-for-devops) بأسماء زي VPC و Security Group.
