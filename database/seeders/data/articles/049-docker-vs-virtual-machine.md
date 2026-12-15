---
slug: docker-vs-virtual-machine
kind: article
tag: Docker
icon: container
title: الفرق بين Docker و Virtual Machine: شرح بسيط وإمتى تختار إيه
seo_title: الفرق بين Docker و Virtual Machine
excerpt: الـ container مش VM خفيفة. الفرق الحقيقي في العزل والحجم والسرعة، وليه في الشغل الاتنين بيشتغلوا مع بعض.
published_at: 2026-12-11
---
الإجابة المنتشرة "الـ container هو VM خفيفة" سهلة بس غلط، وبتخليك تاخد قرارات غلط في الأمان والتصميم.

## الفرق في سطر

الـ **VM** بتشغّل نظام تشغيل كامل بـ kernel خاص بيها على جهاز وهمي. الـ **container** مجرد process على السيرفر، بس معزولة، وبتستخدم نفس الـ kernel.

جرّب:

```bash
uname -r
docker run --rm alpine uname -r
```

على Linux هتلاقي نفس الرقم. وعلى Mac و Windows هتلاقي kernel الـ VM الصغيرة اللي Docker Desktop مشغلها في الخلفية.

## إزاي الـ container معزول؟

بخاصيتين في Linux نفسه:

- **Namespaces:** بتخلي الـ process تشوف شبكة وملفات و processes خاصة بيها بس.
- **Cgroups:** بتحدد ليها قد إيه CPU وذاكرة.

## المقارنة

| | VM | Container |
|---|---|---|
| وقت التشغيل | عشرات الثواني | أقل من ثانية غالبًا |
| الحجم | جيجات | ميجات |
| العزل | أقوى | أضعف، الـ kernel مشترك |
| نظام مختلف | Windows على Linux، عادي | لأ، نفس نوع الـ kernel |
| على السيرفر الواحد | عشرات | مئات |
| التحديث | بتحدّث النظام جواها | بتبني image جديدة |

## إمتى VM؟

- محتاج نظام تشغيل مختلف أو kernel معين.
- كود مش واثق فيه، أو عملاء مختلفين لازم يتعزلوا عن بعض تمامًا.
- برنامج قديم متعود يتسطب على سيرفر كامل.

## إمتى container؟

- تطبيقات ويب و APIs و workers.
- عايز نفس البيئة على جهازك وفي الـ CI وعلى production.
- بتنزّل كتير، أو بتزود وتقلل النسخ حسب الزحمة.

## في الواقع: الاتنين

الـ containers بتاعتك على AWS شغالة جوه EC2، ودي VM. الـ VM بتدي العزل القوي وبتقسم السيرفرات، والـ containers بتقسم التطبيقات جواها. و Kubernetes بيدير الـ containers على مجموعة VMs.

وفيه حلول في النص زي Firecracker اللي AWS Lambda شغالة عليها: VMs صغيرة جدًا بتقوم في أجزاء من الثانية.

## غلطات سببها الخلط بينهم

- **تدخل الـ container وتعدّل فيه:** التعديل هيضيع. عدّل الـ Dockerfile وابني من جديد.
- **تحط التطبيق والداتابيز و Nginx في container واحد:** خلي كل process في container، واربطهم بـ [Compose](/blog/docker-compose-tutorial).
- **تشغّله بـ root عشان "ده معزول":** لو حصل اختراق للـ kernel المشترك، root جوه ممكن يبقى root بره. شوف [تأمين Docker](/blog/docker-security).

جاهز تبدأ؟ [درس Docker للمبتدئين](/blog/docker-tutorial) من أول container.
