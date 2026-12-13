---
slug: git-leaked-secret
kind: lesson
tag: Git
icon: branch
title: رفعت باسورد أو API key على GitHub؟ اعمل الخطوات دي فورًا
seo_title: رفعت secret على GitHub؟ خطوات الحل
excerpt: الترتيب الصح: الغي المفتاح الأول، راجع الاستخدام، نضّف الـ history، وامنع إنها تحصل تاني بـ pre-commit و gitignore.
published_at: 2026-03-20
---
أول حاجة ما تعملهاش: تمسح الملف وتعمل commit جديد وتقول خلاص. المفتاح لسه موجود في الـ history، وفيه bots بتفحص GitHub طول الوقت وبتلاقي المفاتيح في دقايق.

## 1. الغي المفتاح فورًا

قبل أي تنضيف. طالما اترفع، اعتبره في إيد حد تاني، حتى لو الـ repo خاص.

- **AWS:** اعمل Deactivate للـ access key من IAM، واعمل واحد جديد.
- **باسورد داتابيز:** غيّره، واقفل الجلسات المفتوحة.
- **GitHub token:** امسحه من Settings.

## 2. شوف حد استخدمه ولا لأ

على AWS افتح CloudTrail ودوّر بالـ access key. راجع كمان أي EC2 أو IAM users جديدة، وبص على كل الـ regions، لأن اللي بيسرقوا مفاتيح بيشغلوا سيرفرات في region إنت مش بتفتحها.

## 3. نضّف الـ history

```bash
pip install git-filter-repo
git clone --mirror git@github.com:org/app.git
cd app.git
git filter-repo --path .env --invert-paths
git push --mirror --force
```

ولو السر جوه ملف مش عايز تمسحه كله، استبدل النص:

```bash
echo 'S3cretPass==>REMOVED' > /tmp/replace.txt
git filter-repo --replace-text /tmp/replace.txt
```

> ده بيغيّر كل الـ hashes. بلّغ الفريق قبلها، وكل واحد يعمل clone جديد.

وحتى بعد التنضيف، النسخ اللي اتعملها fork والـ cache على GitHub ممكن يفضل فيها. عشان كده الخطوة 1 هي الحل الحقيقي، ودي مجرد تنضيف.

## 4. امنعها قبل ما تحصل

**ملف `.gitignore` من أول يوم:**

```text
.env
*.pem
*.tfstate
*.tfvars
```

الملف اللي اترفع قبل كده مش هيتأثر بـ `.gitignore`. شيله من المتابعة بـ `git rm --cached .env`.

**فحص قبل كل commit:** في `.pre-commit-config.yaml`:

```yaml
repos:
  - repo: https://github.com/gitleaks/gitleaks
    rev: v8.21.2
    hooks:
      - id: gitleaks
```

```bash
pip install pre-commit && pre-commit install
```

**فعّل Push protection** من إعدادات GitHub، وهيرفض الـ push لو لقى مفتاح معروف شكله.

## 5. شيل الحاجة للسر أصلًا

أحسن سر هو اللي مش موجود:

- الـ CI يكلم AWS بـ [OIDC](/blog/github-actions-oidc) بدل access keys.
- السيرفرات تستخدم IAM roles.
- التطبيقات تقرا من Secrets Manager أو Vault وقت التشغيل.

إزاي تتعامل مع الأسرار في الـ pipeline نفسه؟ التفاصيل في [secrets في CI/CD](/blog/ci-cd-secrets).
