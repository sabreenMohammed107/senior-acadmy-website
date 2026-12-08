# Deploy: seniorsteps.net

الموقع شغال على استضافة Namecheap المشتركة، ومربوط بالريبو ده على GitHub عن طريق **cPanel Git Version Control**. الـ deploy بيتعمل من برانش `main`.

## السيرفر

| | |
|---|---|
| الدومين | `https://www.seniorsteps.net` (الـ `seniorsteps.net` من غير www بيتحوّل لـ www) |
| الاستضافة | Namecheap · خطة Stellar Plus (`greenhouse-eg.info`) |
| cPanel | `https://premium33.web-hosting.com:2083`، أو من Namecheap: Hosting List ← Go to cPanel |
| يوزر cPanel | `greeebyw` (الـ home هو `/home/greeebyw`) |
| نسخة الريبو على السيرفر | `~/repositories/senior-acadmy-website` (cPanel ← Git Version Control) |
| التطبيق | `~/seniorsteps-app` (Laravel، وفيه `.env` و`vendor/` و`storage/`) |
| الـ document root | `~/public_html/seniorsteps`، و`~/seniorsteps-app/public` عبارة عن symlink ليه |

الباسوردات مش متسجلة هنا. سجل دخول Namecheap بنفسك وبعدين ادخل على cPanel.

## إزاي تعمل deploy

1. اعمل merge للشغل في `main` واعمل push على GitHub.
2. لو اتغير `resources/js` أو `resources/css`، شغّل `npm run build` قبل الـ commit. فولدر `public/build` متسجل في git لأن السيرفر مفيهوش Node يعمل build.
3. في cPanel افتح **Git Version Control**، وجنب `senior-acadmy-website` دوس **Manage**، وبعدين افتح تاب **Pull or Deploy**:
   - **Update from Remote**: بيجيب آخر `main` من GitHub.
   - **Deploy HEAD Commit**: بيشغّل `.cpanel.yml`، وده بيشغّل `deploy/cpanel-deploy.sh`.
4. افتح `https://www.seniorsteps.net` واتأكد إن الصفحات اللي اتغيرت شغالة.

### السكريبت `deploy/cpanel-deploy.sh` بيعمل إيه

1. بياخد نسخة احتياطية من الكود الحالي في `~/backups/seniorsteps-app/before-<التاريخ>.tar.gz`، من غير `vendor` واللوجز والـ uploads.
2. بينسخ التطبيق لـ `~/seniorsteps-app`، كله ما عدا `public/`.
3. بينسخ `public/` لـ `~/public_html/seniorsteps`.
4. بيشغّل `php artisan migrate --force`، وبعدين `optimize:clear` و`optimize`.

مش بيلمس أبدًا: `.env`، و`storage/`، و`vendor/`، و`public/index.php`، و`public/uploads/`.

## حاجات لازم تاخد بالك منها

- **`public/index.php` على السيرفر مختلف عن git، وده مقصود.** فيه مسارات ثابتة لـ `/home/greeebyw/seniorsteps-app/...`، لأن الـ document root فولدر حقيقي، و`__DIR__` بيطلع منه هو مش من التطبيق. السكريبت مش بيكتب فوقه.
- **الملفات اللي بتتمسح من git ما بتتمسحش من السيرفر.** لو مسحت ملف ومحتاجه يختفي من السيرفر، امسحه بإيدك من File Manager.
- **ما تعدّلش ملفات على السيرفر مباشرة.** أي تعديل بيتعمل في git وبيتعمله deploy، عشان التعديل ما يتمسحش في الـ deploy اللي بعده.
- **لو `composer.json` اتغير:** افتح Terminal في cPanel، وادخل `~/seniorsteps-app`، وشغّل `composer install --no-dev`.
- **لو الـ deploy فشل:** اللوج في `~/.cpanel/logs/`، والنسخة الاحتياطية في `~/backups/seniorsteps-app/`.

## سجل

- **8 ديسمبر 2026:** كان فيه شغل متعدّل على السيرفر مباشرة ومش موجود في git: مراحل الـ DevOps Workshop، وتحويلات HTTPS وwww. اتسجل في git في commit `35d64d2` واتعمله merge، وبعد كده السيرفر اتربط بـ git.
