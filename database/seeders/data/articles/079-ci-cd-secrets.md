---
slug: ci-cd-secrets
kind: article
tag: CI/CD
icon: pipeline
title: إزاي تتعامل مع الأسرار في CI/CD من غير ما تتسرب
seo_title: إدارة secrets في CI/CD بأمان
excerpt: فين تحط الباسورد، وليه OIDC أحسن من المفاتيح، والحالات اللي فيها السر بيظهر في اللوج مع إنه masked.
published_at: 2025-05-31
---
الـ pipeline معاه مفاتيح production، وبيشغّل كود جاي من ناس ومكتبات كتير. ده بيخليه هدف مغري، وغالبًا هو أضعف حتة.

## القاعدة: من الأحسن للأسوأ

1. **مفيش سر أصلًا:** هوية مؤقتة بـ OIDC.
2. **سر في مكان مخصوص:** Vault أو AWS Secrets Manager، والـ pipeline يقراه وقت الحاجة.
3. **secrets الأداة نفسها:** GitHub Secrets أو Jenkins Credentials.
4. **متغير في ملف الـ YAML:** لأ.
5. **في الكود:** [اتصرف فورًا](/blog/git-leaked-secret).

## OIDC في سطور

GitHub بيدي كل run هوية موقّعة، و AWS بتتأكد منها وتدي مفاتيح بتنتهي بعد ساعة:

```yaml
permissions:
  id-token: write
  contents: read
steps:
  - uses: aws-actions/configure-aws-credentials@v4
    with:
      role-to-assume: arn:aws:iam::123456789012:role/deploy
      aws-region: eu-west-1
```

مفيش مفتاح متخزن يتسرق. الشرح الكامل في [GitHub Actions OIDC](/blog/github-actions-oidc).

## الـ masking مش حماية

الأداة بتستبدل النص بـ `***` لو ظهر زي ما هو. لو اتغير شكله، هيظهر عادي: base64، أو متقسم على سطور، أو جوه JSON. عشان كده:

- ما تستخدمش `set -x` في script فيه أسرار.
- ما تطبعش `env` كله للتشخيص.
- `curl -v` بيطبع الـ headers، ومنها Authorization.

## مرر السر صح

غلط، لأنه بيبان في قايمة الـ processes، وممكن يكسر الـ shell:

```yaml
- run: ./deploy.sh ${{ secrets.DB_PASSWORD }}
```

صح:

```yaml
- run: ./deploy.sh
  env:
    DB_PASSWORD: ${{ secrets.DB_PASSWORD }}
```

ونفس الفكرة لأي نص جاي من بره، زي عنوان الـ PR. لو حطيته جوه `run` مباشرة، حد ممكن يكتب أمر في العنوان ويتنفذ عندك.

## قسّم الصلاحيات

- سر الـ production متاح للـ deploy job بس، عن طريق Environments ومعاها موافقة.
- الـ pipeline بتاع الـ PR ياخد قراية بس.
- سر مختلف لكل بيئة. لو staging اتسرب، production سليم.

## pull_request_target

حدث في GitHub Actions بيشتغل بصلاحيات الـ repo الأصلي وأسراره، حتى لو الـ PR جاي من fork. لو عملت checkout لكود الـ PR وشغّلته، إنت كده إديت أي حد على الإنترنت أسرارك. استخدم `pull_request` العادي.

## Docker build

`ARG TOKEN=...` بيفضل ظاهر في الـ image. استخدم:

```yaml
- uses: docker/build-push-action@v6
  with:
    secrets: |
      npm_token=${{ secrets.NPM_TOKEN }}
```

## غيّرها بانتظام

أي سر عمره سنة، ناس كتير شافته ومنهم اللي ساب الشركة. اعمل قايمة: السر، وبيستخدمه مين، وآخر مرة اتغير. ولو تغييره محتاج يوم شغل، دي المشكلة اللي تحلها الأول.
