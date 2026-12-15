---
slug: git-undo-changes
kind: lesson
tag: Git
icon: branch
title: غلطت في Git؟ إزاي ترجع في أي حاجة: restore و reset و revert و reflog
seo_title: إزاي ترجع في commit: git reset و revert
excerpt: جدول بكل غلطة وأمرها: ملف عدّلته، commit لسه ما اترفعش، commit اترفع، و branch اتمسح.
published_at: 2025-05-17
---
أي حاجة عملتلها commit في Git تقريبًا ليها رجوع. السؤال المهم قبل أي أمر: **هل الـ commit اترفع على السيرفر ولا لسه عندك؟**

## اختار حالتك

| اللي حصل | الأمر |
|---|---|
| عدّلت ملف وعايز ترجعه | `git restore app.py` |
| عملت `git add` بالغلط | `git restore --staged app.py` |
| رسالة آخر commit غلط | `git commit --amend` |
| نسيت ملف في آخر commit | `git add f && git commit --amend --no-edit` |
| آخر commit غلط ولسه ما اترفعش | `git reset --soft HEAD~1` |
| الـ commit اترفع وحد سحبه | `git revert <hash>` |
| مسحت branch بالغلط | `git reflog` |

> `git restore` على ملف ما عملتلوش commit بيمسح تعديلاتك نهائي. دي الحالة الوحيدة اللي Git مش هينقذك فيها.

## reset بأنواعه

```bash
git reset --soft HEAD~1    # undo commit, keep staged
git reset HEAD~1           # undo commit, keep files
git reset --hard HEAD~1    # undo everything
```

الأول هو اللي هتحتاجه غالبًا: الـ commit راح، وشغلك زي ما هو جاهز تعمله commit تاني صح. و `--hard` بيرمي التعديلات، فاعمل `git stash` قبلها لو مش متأكد.

## revert للي اترفع

```bash
git revert a1b2c3d
git push
```

`revert` بيعمل commit جديد عكس القديم. الـ history بيفضل سليم، ومحدش من الفريق بيتأثر. وده الصح على `main` دايمًا.

لو الـ commit ده merge:

```bash
git revert -m 1 <merge-hash>
```

`-m 1` معناها "ارجع للحالة اللي كان عليها main قبل الدمج".

## reflog: شبكة الأمان

Git بيسجل كل مكان الـ `HEAD` راحله، حتى بعد `reset --hard`:

```bash
git reflog
# a1b2c3d HEAD@{0}: reset: moving to HEAD~3
# 9f8e7d6 HEAD@{1}: commit: add payment

git switch -c rescue 9f8e7d6
```

كده رجّعت شغلك في branch جديد. السجل ده محلي على جهازك بس، وبيفضل 90 يوم افتراضيًا للـ commits اللي ليها مكان، و 30 للي اتسابت.

## مسحت branch؟

نفس الفكرة: لاقي آخر commit فيه من `git reflog`، وبعدين `git branch feature <hash>`.

## رفعت باسورد؟

هنا `revert` مش كفاية، لأن الباسورد لسه موجود في الـ history. الأول غيّر الباسورد نفسه، وبعدين شوف [إزاي تتصرف لو سر اتسرب على GitHub](/blog/git-leaked-secret).
