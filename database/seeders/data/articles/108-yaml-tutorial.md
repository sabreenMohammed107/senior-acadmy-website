---
slug: yaml-tutorial
kind: lesson
tag: DevOps
icon: infinity
title: شرح YAML: الأساسيات و 8 أخطاء بتضيّع وقتك
seo_title: شرح YAML بالعربي للمبتدئين
excerpt: القوايم والقواميس والنصوص الطويلة، وليه NO بتبقى false، والفرق بين الشرطة العمودية و علامة أكبر من.
published_at: 2025-08-15
---
Kubernetes و Ansible و GitHub Actions و Compose، كلهم بنفس الشكل. لو فهمت YAML مرة واحدة، هتوفر ساعات من رسايل `mapping values are not allowed here`.

## الأساس في 10 سطور

```yaml
name: api              # key and value
replicas: 3            # number
debug: false           # boolean
ports:                 # list
  - 80
  - 443
env:                   # nested
  LOG_LEVEL: info
tags: [web, prod]      # inline list
limits: { cpu: 1 }     # inline map
```

المسافات هي اللي بتحدد مين جوه مين. مسافتين لكل مستوى، و**ممنوع Tab**.

## قايمة فيها قواميس

أكتر شكل هتقابله:

```yaml
containers:
  - name: api
    image: my-api:1.4.0
  - name: proxy
    image: nginx:1.27
```

كل `-` بتبدأ عنصر جديد، واللي تحتها بنفس المحاذاة تابع ليها.

## نص طويل

```yaml
script: |
  echo "line one"
  echo "line two"
summary: >
  this becomes
  one long line
```

- `|` بتحافظ على السطور. للـ scripts.
- `>` بتلزقهم في سطر واحد. للوصف.
- `|-` زي الأولى، من غير سطر فاضي في الآخر.

## الأخطاء التمانية

**1. Tab بدل مسافات.** خلي المحرر يحولها لوحده.

**2. `NO` و `yes` و `on`** بتتقرا true أو false في قراءات كتير. حطها بين علامتين تنصيص.

**3. الإصدارات:** `1.10` بتبقى رقم `1.1`. اكتب `"1.10"`.

**4. أرقام بتبدأ بصفر:** `0644` ممكن تتقرا رقم ثماني. في Ansible اكتب `"0644"`.

**5. نقطتين جوه نص:**

```yaml
msg: "error: not found"
```

من غير التنصيص هيفتكرها مفتاح جديد.

**6. `#` بعد مسافة** بتبدأ تعليق. باسورد زي `abc #1` هيتقطع.

**7. مفتاح متكرر:** التاني بيكسب في صمت، والأول بيختفي.

**8. محاذاة غلط بس صحيحة:** الملف يتقرا، والإعداد في المكان الغلط. وده أصعب واحد، لأن مفيش error.

## ما تكررش: anchors

```yaml
x-common: &common
  restart: unless-stopped
  logging:
    driver: local

services:
  api:
    <<: *common
    image: my-api:1.4.0
  worker:
    <<: *common
    image: my-worker:1.4.0
```

شغالة في Compose و GitLab CI. مش كل الأدوات بتدعم `<<`، فجرّب الأول.

## افحص قبل ما ترفع

```bash
yamllint config.yaml
yq '.services.api' compose.yaml
kubectl apply --dry-run=server -f deploy.yaml
docker compose config
```

`yamllint` بيمسك الشكل. والأداة نفسها بتمسك المعنى، ودي اللي هتكشف الخطأ رقم 8.

وفي VS Code، إضافة YAML من Red Hat بتكمّلك الأسماء وبتعلّم على الغلط وإنت بتكتب.

جرّب اللي اتعلمته على ملف حقيقي في [درس Docker Compose](/blog/docker-compose-tutorial).
