---
slug: certbot-https-nginx
kind: lesson
tag: Linux
icon: terminal
title: HTTPS مجاني لموقعك: Let's Encrypt و Certbot مع Nginx
seo_title: شرح Certbot و Let's Encrypt مع Nginx
excerpt: شهادة SSL مجانية في 5 دقايق بتتجدد لوحدها، وإزاي تعمل wildcard، وتحل أشهر أسباب فشل الـ challenge.
published_at: 2025-04-30
---
المتصفح بيكتب "Not secure" على أي موقع من غير HTTPS، وجوجل بيفضّل اللي عنده. Let's Encrypt بتديك الشهادة مجانًا، و Certbot بيطلبها ويجددها لوحده.

## قبل ما تبدأ

1. الدومين بيشاور على السيرفر: `dig +short example.com`.
2. بورت 80 و 443 مفتوحين، في السيرفر وفي لوحة الكلاود.
3. عندك `server_name example.com www.example.com;` في إعداد Nginx.

## التركيب والتشغيل

```bash
sudo snap install --classic certbot
sudo ln -s /snap/bin/certbot /usr/bin/certbot
sudo certbot --nginx -d example.com -d www.example.com
```

Certbot هيثبت إنك صاحب الدومين، ويجيب الشهادة، ويعدّل ملف Nginx، ويحوّل http لـ https.

## التجديد

الشهادة عمرها قصير عن قصد، والتجديد أوتوماتيك. اتأكد إنه شغال:

```bash
sudo certbot renew --dry-run
systemctl list-timers | grep certbot
```

> التجديد بيفشل في صمت لو حد قفل بورت 80 بعدين. راقب تاريخ انتهاء الشهادة من بره السيرفر، وخد alert قبلها بأسبوعين.

تشوف التاريخ بنفسك:

```bash
echo | openssl s_client -connect example.com:443 -servername example.com 2>/dev/null \
  | openssl x509 -noout -dates
```

## الـ challenge بتفشل؟

| الرسالة | السبب |
|---|---|
| `Timeout during connect` | بورت 80 مقفول |
| `404` على `/.well-known/acme-challenge/` | الطلب بيروح لسيرفر تاني أو لـ location غلط |
| `DNS problem: NXDOMAIN` | الدومين مش متسجل أو لسه ما انتشرش |
| `too many failed authorizations` | جرّبت كتير، استنى ساعة |

وانت بتجرّب استخدم `--staging`، لأن السيرفر الحقيقي عليه حد لعدد المحاولات.

## شهادة لكل الـ subdomains

الـ wildcard محتاجة إثبات عن طريق DNS مش HTTP:

```bash
sudo certbot certonly --dns-cloudflare \
  --dns-cloudflare-credentials /root/.cloudflare.ini \
  -d example.com -d '*.example.com'
```

فيه plugins لمعظم مزودي DNS. والطريقة دي كمان بتنفع لو السيرفر مش مفتوح للإنترنت.

## بعد ما تخلص

- جرّب إن `http://` بيتحول لـ `https://`.
- لو التطبيق دخل في redirect loop، يبقى ناقص `X-Forwarded-Proto` في [إعداد الـ reverse proxy](/blog/nginx-reverse-proxy).
- لو عندك load balancer على AWS، استخدم شهادة ACM عليه بدل Certbot على كل سيرفر.
- في Kubernetes نفس الشغل بيعمله `cert-manager`.
