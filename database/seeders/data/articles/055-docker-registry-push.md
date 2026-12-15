---
slug: docker-registry-push
kind: lesson
tag: Docker
icon: container
title: ارفع Docker image على Docker Hub و GHCR و ECR خطوة بخطوة
seo_title: رفع Docker image على registry بالعربي
excerpt: الأوامر لكل registry، وإزاي تسمّي الـ tags صح، وحل denied و unauthorized، وحدود السحب في Docker Hub.
published_at: 2025-04-08
---
بنيت الـ image على جهازك، والسيرفر محتاج ياخدها من مكان. المكان ده هو الـ registry، زي GitHub بس للـ images.

## الاسم هو اللي بيحدد المكان

```text
ghcr.io / org / api : 1.4.0
registry  owner repo  tag
```

لو مفيش registry في الأول، Docker بيفترض Docker Hub.

## Docker Hub

```bash
docker login
docker tag api:1.4.0 myuser/api:1.4.0
docker push myuser/api:1.4.0
```

استخدم access token من إعدادات الحساب، مش الباسورد.

## GitHub Container Registry

```bash
echo "$GITHUB_TOKEN" | docker login ghcr.io -u USERNAME --password-stdin
docker push ghcr.io/org/api:1.4.0
```

الـ token محتاج صلاحية `write:packages`. وجوه GitHub Actions استخدم الـ token الجاهز:

```yaml
permissions:
  packages: write
steps:
  - uses: docker/login-action@v3
    with:
      registry: ghcr.io
      username: ${{ github.actor }}
      password: ${{ secrets.GITHUB_TOKEN }}
```

## AWS ECR

```bash
aws ecr create-repository --repository-name api
aws ecr get-login-password --region eu-west-1 \
  | docker login --username AWS --password-stdin 123456789012.dkr.ecr.eu-west-1.amazonaws.com
docker push 123456789012.dkr.ecr.eu-west-1.amazonaws.com/api:1.4.0
```

الدخول بينتهي بعد 12 ساعة. ولازم الـ repository يتعمل قبل أول push.

`--password-stdin` في كل الأمثلة عشان الباسورد ما يتسجلش في الـ history.

## سمّي الـ tags صح

| الـ tag | رأيي |
|---|---|
| `latest` | للتجربة بس، لأنك مش عارف إيه اللي جواه |
| `1.4.0` | للإصدارات |
| `sha-9f8e7d6` | لكل build في الـ CI، وبيربطك بالكود |

وما تعيدش استخدام tag اتنشر. في ECR فعّل tag immutability، وهيرفض الـ push على tag موجود.

## مشاكل الدخول

- **denied: requested access to the resource is denied:** الاسم غلط، أو مش داخل، أو الـ repo مش بتاعك. راجع الاسم الأول.
- **unauthorized على السيرفر وهو شغال على جهازك:** السيرفر محتاج `docker login` لوحده. وفي Kubernetes محتاج [imagePullSecret](/blog/imagepullbackoff).
- **toomanyrequests:** Docker Hub بيحط حد لعدد مرات السحب، خصوصًا من غير login. سجّل دخول في الـ CI، أو خزّن نسخة من الـ base images عندك.

## نضّف القديم

كل build بيزود مساحة وفلوس. في ECR اعمل lifecycle policy تسيب آخر 20 image مثلًا. بس اتأكد إن اللي شغال على production مش هيتمسح، وإلا أول node جديد مش هيلاقي الـ image.
