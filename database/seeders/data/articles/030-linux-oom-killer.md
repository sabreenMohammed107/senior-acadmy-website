---
slug: linux-oom-killer
kind: article
tag: Linux
icon: terminal
title: شرح OOM Killer: مين اللي قتل الـ process بتاعتي؟
seo_title: شرح OOM Killer في Linux و OOMKilled
excerpt: تطبيقك بيختفي من غير error؟ إزاي تتأكد إن الـ OOM Killer هو السبب، سواء على سيرفر أو في Docker و Kubernetes، وتحلها صح.
published_at: 2025-06-03
---
التطبيق كان شغال، وفجأة اختفى. مفيش exception ولا سطر في اللوج بتاعه. السبب الأشهر إن Linux نفسه هو اللي قتله.

## إيه اللي بيحصل؟

لما الذاكرة تخلص تمامًا، الـ kernel قدامه اختيارين: السيرفر كله يقف، أو يضحّي بـ process واحدة. الـ OOM Killer بيختار التاني. بيدّي كل process نقط على حسب استهلاكها، ويقتل صاحبة أعلى نقط بإشارة `SIGKILL`، ودي ما ينفعش حد يمسكها. عشان كده التطبيق ما بيلحقش يكتب حاجة.

## إزاي تتأكد؟

على السيرفر:

```bash
sudo dmesg -T | grep -i -E "out of memory|oom"
journalctl -k | grep -i oom
```

في Docker:

```bash
docker inspect api --format '{{.State.OOMKilled}} {{.State.ExitCode}}'
```

في Kubernetes:

```bash
kubectl describe pod api-xyz | grep -A5 "Last State"
```

لو لقيت `OOMKilled` و `Exit Code: 137` يبقى هو. 137 معناها 128 + 9، و 9 هي `SIGKILL`.

## الذاكرة خلصت من السيرفر ولا من الـ container؟

الفرق مهم:

- **السيرفر كله:** مجموع اللي شغال أكبر من الذاكرة. الضحية ممكن تبقى process مالهاش ذنب.
- **الـ container بس:** عدّى الـ limit بتاعه، والسيرفر فيه ذاكرة فاضية. هنا المشكلة في الـ limit أو في التطبيق.

## الحل

1. **اعرف استهلاكه الطبيعي** من المراقبة كام يوم، قبل ما تغيّر أي رقم.
2. **ثابت بس أعلى من الـ limit:** زوّد الـ limit.
3. **بيزيد على طول لحد ما يقع:** ده memory leak. زيادة الـ limit بتأجّل المشكلة بس.
4. **Java:** خلي الـ heap جزء من الـ limit بـ `-XX:MaxRAMPercentage=75`، لأن فيه ذاكرة بره الـ heap.
5. **workers كتير:** كل worker في gunicorn أو php-fpm بياخد نسخته. قلل العدد.

## الـ swap حل؟

بيدي وقت، بس السيرفر بيبقى بطيء جدًا وهو بيستخدمه. مفيد كشبكة أمان صغيرة، مش كبديل للذاكرة.

## احمي الـ process المهمة

على سيرفر فيه داتابيز، تقدر تقلل احتمال إنها تتختار:

```ini
[Service]
OOMScoreAdjust=-500
```

وحط `MemoryMax` للتطبيقات التانية، عشان اللي يزيد عن حده هو اللي يقع لوحده.

في Kubernetes الموضوع مربوط بالـ requests والـ limits. التفاصيل في [شرح requests و limits](/blog/kubernetes-requests-limits).
