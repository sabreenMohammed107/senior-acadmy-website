---
slug: ci-cd-explained
kind: article
tag: CI/CD
icon: pipeline
title: يعني إيه CI/CD؟ شرح الـ pipeline من الـ commit لحد الـ production
seo_title: يعني إيه CI/CD؟ شرح pipeline بالعربي
excerpt: الفرق بين Continuous Integration و Delivery و Deployment، مراحل pipeline محترم، طرق النشر الآمن، وإزاي تختار بين Jenkins و GitHub Actions.
published_at: 2026-12-13
---
CI/CD هو الخط اللي الكود بيمشي عليه من أول الـ commit لحد المستخدم، من غير خطوات يدوية. زي خط الإنتاج في مصنع: كل محطة بتفحص حاجة، واللي فيه عيب ما بيكملش.

## الفرق بين CI و CD و CD

- **Continuous Integration:** كل الفريق بيدمج شغله كل يوم، وكل دمج بيتبني ويتختبر أوتوماتيك.
- **Continuous Delivery:** كل نسخة ناجحة جاهزة للنشر، والنشر بقرار بني آدم.
- **Continuous Deployment:** النسخة الناجحة بتنزل production لوحدها.

شركات كتير واقفة عند الخطوة التانية، وده ممتاز. التالتة محتاجة اختبارات ومراقبة تثق فيهم.

## مراحل pipeline محترم

![مراحل CI/CD pipeline من الـ commit إلى الـ production](/assets/blog/diagrams/ci-cd-explained.webp)

| المرحلة | بتعمل إيه | لو فشلت |
|---|---|---|
| Lint | شكل الكود والأخطاء الواضحة | تتصلح في دقيقة |
| Unit tests | كل جزء لوحده | ما يتعملش merge |
| Build | image واحدة برقم الـ commit | نقف |
| Scan | ثغرات و secrets متسربة | نقف على الخطير |
| Deploy staging | نسخة شبه الحقيقية | نقف |
| Smoke test | أهم رحلة للمستخدم | نقف |
| Deploy production | نشر تدريجي | rollback |

رتّب المراحل من الأسرع للأبطأ، عشان المبرمج يعرف الغلطة في دقيقتين مش بعد نص ساعة.

## أهم قاعدة: ابني مرة واحدة

الـ image اللي اختبرتها في staging هي نفسها بالظبط اللي تنزل production. لو عملت build تاني، إنت بتنشر حاجة محدش اختبرها. الفرق بين البيئات يبقى في الإعدادات بس.

```bash
docker build -t registry.example.com/app:${GIT_SHA} .
docker push registry.example.com/app:${GIT_SHA}
# the same tag is deployed to staging, then to production
```

## طرق النشر من غير ما المستخدم يحس

- **Rolling update:** تبديل النسخ بالتدريج. الافتراضي في [Kubernetes](/blog/kubernetes-tutorial) ومناسب لأغلب الحالات.
- **Blue/Green:** بيئتين كاملتين، وتنقل الـ traffic بضغطة. الرجوع فوري، بس التكلفة ضعف وقت النشر.
- **Canary:** 5% من المستخدمين الأول، ولو الأرقام سليمة تكمّل. محتاج مراقبة كويسة.

خد بالك من الداتابيز: أي تغيير فيها لازم يشتغل مع النسخة القديمة والجديدة مع بعض. ضيف العمود الأول، وبعد كام إصدار امسح القديم.

## Jenkins ولا GitHub Actions ولا GitLab CI؟

| | مناسب لما |
|---|---|
| [Jenkins](/blog/jenkins-pipeline-tutorial) | محتاج تحكم كامل على سيرفراتك، أو الشركة شغالة بيه |
| [GitHub Actions](/blog/github-actions-tutorial) | الكود على GitHub وعايز تبدأ بسرعة |
| GitLab CI | الكود على GitLab وعايز كل حاجة في مكان واحد |

الأفكار واحدة في التلاتة: stages و jobs و secrets و artifacts. اتعلم واحدة كويس، والتانية هتاخد منك أيام.

## إزاي تعرف إن الـ pipeline كويس؟

أربع أرقام معروفين باسم DORA metrics:

1. بتعمل deploy كل قد إيه؟
2. الـ commit بياخد وقت قد إيه لحد production؟
3. كام في المية من النشر بيعمل مشكلة؟
4. بترجع لوضعك في قد إيه لو حصل عطل؟

قيسهم قبل ما تشتري أي أداة جديدة.

## أخطاء شائعة

- **اختبار بيفشل أحيانًا ومحدش بيصلحه:** الناس هتتعود تتجاهل اللون الأحمر.
- **Secrets مكتوبة في الـ pipeline:** استخدم secret store، والأفضل [OIDC](/blog/github-actions-oidc).
- **Deploy من غير rollback متجرب:** جربه وإنت هادي، مش وقت العطل.
- **Pipeline بيعدّل production، وكمان فيه ناس بتعدّل بإيدها:** الاتنين هيتخانقوا. الحل [GitOps](/blog/argocd-gitops-tutorial).

## أسئلة شائعة

### أبدأ بإيه لو مفيش أي CI؟

ابدأ بخطوة واحدة: build واختبار على كل pull request. بعد ما الفريق يتعود، ضيف الفحص والنشر.

### CI/CD محتاج Kubernetes؟

لأ. ينفع تنشر على سيرفر واحد بـ SSH، أو على خدمة زي ECS. الفكرة في الأتمتة مش في المكان.
