---
slug: nginx-reverse-proxy
kind: lesson
tag: Linux
icon: terminal
title: شرح Nginx reverse proxy: حط تطبيقك ورا Nginx صح
seo_title: شرح Nginx reverse proxy بالعربي
excerpt: ملف إعداد كامل ومشروح، والـ headers اللي تطبيقك محتاجها، و WebSocket، وتوزيع الحمل على أكتر من سيرفر.
published_at: 2025-08-18
---
تطبيقك شغال على بورت 8000. ما ينفعش تفتحه للإنترنت كده، لأنه محتاج حد قدامه يستقبل HTTPS، ويخدم الملفات الثابتة، ويحميه من الطلبات البطيئة. ده دور الـ reverse proxy.

## الإعداد الأساسي

`/etc/nginx/conf.d/api.conf`:

```nginx
server {
    listen 80;
    server_name api.example.com;

    client_max_body_size 20m;

    location /static/ {
        alias /srv/api/static/;
        expires 7d;
    }

    location / {
        proxy_pass http://127.0.0.1:8000;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
        proxy_read_timeout 60s;
    }
}
```

وقبل أي reload، اختبر:

```bash
sudo nginx -t && sudo systemctl reload nginx
```

`reload` ما بيقطعش الاتصالات المفتوحة، بعكس `restart`.

## ليه الـ headers دي؟

- **`Host`:** من غيره التطبيق هيشوف `127.0.0.1:8000` ويبني لينكات غلط.
- **`X-Forwarded-For`:** من غيره كل زوارك هيبان إنهم جايين من `127.0.0.1`.
- **`X-Forwarded-Proto`:** من غيره التطبيق فاكر إنه http، وده أشهر سبب للـ redirect loop.

ولازم التطبيق نفسه يثق في الـ proxy ده بس. كل framework ليه إعداد اسمه trusted proxies. لو خليته يثق في الكل، أي حد هيقدر يزوّر الـ IP بتاعه.

## السلاش اللي بتغيّر كل حاجة

| الإعداد | طلب `/api/users` بيوصل |
|---|---|
| `location /api/` مع `proxy_pass http://app:8000;` | `/api/users` |
| `location /api/` مع `proxy_pass http://app:8000/;` | `/users` |

السلاش في الآخر معناها "شيل الجزء اللي في location".

## WebSocket

```nginx
location /ws/ {
    proxy_pass http://127.0.0.1:8000;
    proxy_http_version 1.1;
    proxy_set_header Upgrade $http_upgrade;
    proxy_set_header Connection "upgrade";
    proxy_read_timeout 1h;
}
```

## أكتر من سيرفر

```nginx
upstream api {
    least_conn;
    server 10.0.1.11:8000 max_fails=3 fail_timeout=10s;
    server 10.0.1.12:8000 max_fails=3 fail_timeout=10s;
}
```

وخلي `proxy_pass http://api;`. لو سيرفر وقع، Nginx هيبعت للتاني لوحده.

## أخطاء شائعة

- **413 Request Entity Too Large:** زوّد `client_max_body_size`.
- **502 Bad Gateway:** Nginx مش عارف يوصل للتطبيق. شوف [حل مشكلة 502](/blog/nginx-502-bad-gateway).
- **شايف صفحة Nginx الافتراضية:** الـ `server_name` غلط، أو فيه site تاني بياخد الطلب. شوف الإعداد النهائي بـ `sudo nginx -T`.

الخطوة الجاية إنك تضيف [HTTPS مجاني بـ Certbot](/blog/certbot-https-nginx).
