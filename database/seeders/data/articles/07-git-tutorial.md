---
slug: git-tutorial
kind: lesson
tag: Git
icon: branch
title: شرح Git و GitHub بالعربي: من أول commit لحد الـ pull request
seo_title: شرح Git و GitHub بالعربي للمبتدئين
excerpt: درس Git عملي: الـ commit والـ branch والـ merge والـ pull request، حل الـ conflict، وإزاي ترجع في غلطة من غير ما تضيّع شغلك.
published_at: 2026-02-22
---
Git بيحفظ تاريخ مشروعك: مين غيّر إيه، وإمتى، وليه. وفي DevOps دوره أكبر، لأن كل pipeline وكل بنية تحتية بتبدأ من commit.

## الفكرة في دقيقة

![رحلة الملف في Git من فولدر الشغل إلى الريبو البعيد](/assets/blog/diagrams/git-tutorial.webp)

ملفك بيعدي على أربع أماكن:

1. **Working directory:** الملفات اللي بتعدّل فيها.
2. **Staging area:** التعديلات اللي اخترتها للـ commit الجاي.
3. **Local repo:** التاريخ المحفوظ على جهازك.
4. **Remote:** نسخة الفريق على GitHub أو GitLab.

معظم اللخبطة في Git بتختفي لما تسأل: ملفي في أنهي مكان دلوقتي؟

## أول مشروع

```bash
git config --global user.name "Your Name"
git config --global user.email "you@example.com"

mkdir myapp && cd myapp
git init -b main
echo "# My App" > README.md
git status
git add README.md
git commit -m "Add README"
git remote add origin git@github.com:you/myapp.git
git push -u origin main
```

اعمل `git status` كل شوية. بيقولك إنت فين والخطوة الجاية إيه.

## الشغل بالـ branches

الـ branch مساحة تجرب فيها من غير ما تأثر على `main`:

```bash
git switch -c feature/login      # create and switch
# edit files...
git add -p                       # choose changes piece by piece
git commit -m "Add login form"
git push -u origin feature/login
```

بعدها افتح **Pull Request** على GitHub. زميلك بيراجع، والـ CI بيشغّل الاختبارات، ولما الاتنين يوافقوا بيتعمل merge. ده بالظبط المكان اللي [GitHub Actions](/blog/github-actions-tutorial) بيشتغل فيه.

## حل الـ conflict خطوة بخطوة

الـ conflict معناه إن اتنين عدّلوا نفس السطور، و Git محتاج قرارك:

```text
<<<<<<< HEAD
port: 8080
=======
port: 9090
>>>>>>> feature/login
```

1. افهم ليه كل واحد غيّر السطر.
2. سيب القيمة الصح وامسح العلامات التلاتة.
3. `git add config.yml` وبعدين `git commit`.

لو اتلخبطت، `git merge --abort` بيرجعك لقبل ما تبدأ.

## إزاي ترجع في غلطة؟

| الموقف | الأمر |
|---|---|
| عايز ألغي تعديل في ملف قبل الـ commit | `git restore file` |
| أضفت ملف للـ staging بالغلط | `git restore --staged file` |
| نسيت حاجة في آخر commit ولسه ما رفعتش | `git commit --amend` |
| commit غلط واترفع للفريق | `git revert HASH` |
| ضيعت commit | `git reflog` |

القاعدة: لو الـ commit اترفع والناس شافته، استخدم `revert` لأنه بيضيف commit جديد يعكس الغلطة. ما تعيدش كتابة تاريخ مشترك.

> `git restore file` و `git reset --hard` بيمسحوا تعديلات مش محفوظة ومش هترجع. اعمل `git stash` الأول لو مش متأكد.

## ملف .gitignore والـ secrets

```text
.env
*.pem
node_modules/
.terraform/
*.tfstate
```

لو رفعت secret بالغلط، مسح الملف في commit جديد مش كفاية لأنه لسه في التاريخ. **غيّر المفتاح فورًا**، وبعدين نضّف التاريخ.

## رسالة commit تفيد اللي بعدك

- وحشة: `fix` أو `update files`.
- كويسة: `Increase nginx timeout to 60s for report export`.

اكتب إيه اللي اتغير، ولو السبب مش واضح اكتبه في سطر تاني. بعد ست شهور إنت نفسك هتحتاجه.

## أسئلة شائعة

### الفرق بين Git و GitHub؟

Git البرنامج اللي على جهازك. GitHub موقع بيستضيف الـ repos وبيضيف المراجعة والـ CI.

### الفرق بين fetch و pull؟

`fetch` بيجيب الجديد من غير ما يلمس ملفاتك. `pull` بيجيب ويدمج على طول.

### أنهي branching strategy أفضل؟

لمعظم الفرق: branches قصيرة عمرها يوم أو يومين، و merge سريع في `main`. الـ branch اللي عمره شهر بيبقى conflict كبير.

الخطوة الجاية: [يعني إيه CI/CD](/blog/ci-cd-explained).
