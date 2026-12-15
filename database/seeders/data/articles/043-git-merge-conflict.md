---
slug: git-merge-conflict
kind: lesson
tag: Git
icon: branch
title: حل Git merge conflict خطوة بخطوة من غير ما تضيّع شغل حد
seo_title: حل مشكلة Git merge conflict
excerpt: يعني إيه العلامات الغريبة دي، وإزاي تختار الصح، وتختبر بعد الحل، وعادات بتقلل الـ conflicts.
published_at: 2025-07-13
---
الـ conflict مش خطأ. Git بيقولك: "انتوا الاتنين عدّلتوا نفس السطر، وأنا مش هخمّن مين صح". القرار ليك.

## اللي هتشوفه

```text
<<<<<<< HEAD
TIMEOUT = 30
=======
TIMEOUT = 60
>>>>>>> main
```

- فوق `=======`: النسخة اللي إنت واقف عليها.
- تحتها: النسخة اللي جاية.

خد بالك: في `rebase` المعنى بيتعكس. `HEAD` بتبقى `main`، واللي تحت هو شغلك إنت.

## خطوات الحل

1. شوف الملفات: `git status`.
2. اعرف ليه كل طرف غيّر: `git log --merge -p -- config.py`.
3. افتح الملف، واكتب النسخة الصح، وامسح التلات علامات. ممكن الحل يبقى دمج الاتنين مش اختيار واحد.
4. اتأكد إن مفيش علامات فاضلة: `git diff --check`.
5. **شغّل الـ tests.** الملف ممكن يبقى من غير conflict والكود مكسور.
6. `git add config.py` وبعدها `git merge --continue` أو `git rebase --continue`.

لو اتلخبطت، `git merge --abort` بترجعك للأول من غير خساير.

## خد نسخة كاملة من ملف

```bash
git checkout --ours config.py      # the branch I am on
git checkout --theirs config.py    # the incoming one
```

ونفس العكس في الـ rebase: `--ours` هي `main`.

## حالات خاصة

**ملفات lock زي `package-lock.json`:** ما تحلهاش بإيدك. خد نسخة `main`، وشغّل `npm install` يعيد توليدها.

**ملف اتمسح عند حد واتعدّل عند التاني:** اسأل ليه اتمسح. لو اتنقل لمكان تاني، انقل التعديل هناك.

**نفس الـ conflict بيتكرر في كل rebase:** خلي Git يفتكر حلك:

```bash
git config --global rerere.enabled true
```

## شوف الأصل كمان

```bash
git config --global merge.conflictStyle zdiff3
```

بعدها هيظهرلك جزء تالت فيه السطر قبل ما أي حد يغيّره، وده بيخلي القرار أسهل بكتير.

## قلل الـ conflicts

- **PRs صغيرة:** branch عمره يوم أحسن من branch عمره أسبوعين.
- **اسحب `main` كل يوم** بدل مرة في الآخر.
- **افصل إعادة التنسيق** في PR لوحده، وخلي formatter أوتوماتيك يوحّد الشكل.
- **قسّم الملفات الكبيرة** اللي الكل بيعدل فيها.

أسلوب الفريق في الـ branches بيفرق جدًا هنا. قارن بين الأساليب في [Git branching strategies](/blog/git-branching-strategies).
