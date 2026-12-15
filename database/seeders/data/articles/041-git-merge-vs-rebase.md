---
slug: git-merge-vs-rebase
kind: article
tag: Git
icon: branch
title: الفرق بين git merge و git rebase وإمتى تستخدم كل واحد
seo_title: الفرق بين git merge و git rebase
excerpt: شرح بالرسم للفرق، والقاعدة الذهبية اللي بتحميك من تخريب شغل زمايلك، وإيه اللي الفرق بتعمله فعلًا.
published_at: 2025-09-28
---
الاتنين بيعملوا نفس الهدف: يجيبوا التغييرات من branch لـ branch. الفرق في شكل الـ history بعدها.

## merge

```bash
git switch feature
git merge main
```

بيعمل commit جديد بيربط الفرعين، ومش بيلمس أي commit قديم.

```text
A---B---C  main
 \       \
  D---E---M  feature
```

## rebase

```bash
git switch feature
git rebase main
```

بياخد الـ commits بتاعتك ويعيد كتابتها فوق آخر `main`، كأنك بدأت الشغل النهارده.

```text
A---B---C---D'---E'  feature
```

لاحظ إن `D'` مش هي `D`. محتواها واحد بس الـ hash مختلف، ودي أصل كل المشاكل.

## المقارنة

| | merge | rebase |
|---|---|---|
| الـ history | حقيقي بس متشعب | خط مستقيم سهل القراية |
| بيعيد كتابة commits | لأ | أيوه |
| الـ conflicts | مرة واحدة | ممكن مع كل commit |
| آمن على branch مشترك | أيوه | لأ |

## القاعدة الذهبية

**ما تعملش rebase لـ branch حد تاني شغال عليه.**

لو عملت، النسخة اللي عنده هتبقى مختلفة عن اللي على السيرفر، وهيلاقي commits متكررة و conflicts غريبة. الـ branch بتاعك لوحدك؟ اعمل اللي إنت عايزه.

بعد الـ rebase هتحتاج push بالقوة. استخدم النسخة الآمنة:

```bash
git push --force-with-lease
```

دي بترفض لو حد رفع حاجة إنت ما شفتهاش، بعكس `--force` اللي بتمسح شغله.

## الفرق بتعمل إيه فعلًا؟

الأسلوب المنتشر بياخد ميزة الاتنين:

1. وإنت شغال على branch بتاعك: `git pull --rebase origin main` كل يوم.
2. قبل الـ PR نضّف الـ commits: `git rebase -i origin/main`.
3. الدمج في `main` يبقى من GitHub بـ squash merge، فكل PR بيبقى commit واحد مفهوم.

ولو عايز `git pull` يعمل rebase دايمًا:

```bash
git config --global pull.rebase true
```

## لخبطت في نص الـ rebase؟

```bash
git rebase --abort
```

هترجع لأول ما بدأت. ولو خلصته وندمت، `git reflog` هيوريك مكانك القديم وترجعله. التفاصيل في [إزاي ترجع في أي غلطة في Git](/blog/git-undo-changes).
