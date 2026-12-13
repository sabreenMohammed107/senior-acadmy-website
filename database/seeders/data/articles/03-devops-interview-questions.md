---
slug: devops-interview-questions
kind: article
tag: Career
icon: users
title: أسئلة إنترفيو DevOps: 25 سؤال بإجابات مختصرة وعملية
seo_title: أسئلة إنترفيو DevOps بالإجابات (25 سؤال)
excerpt: أشهر أسئلة مقابلات DevOps في Linux و Docker و Kubernetes و CI/CD و Terraform، بإجابات قصيرة تقدر تقولها، وسيناريوهات أعطال حقيقية.
published_at: 2026-10-05
---
إنترفيو DevOps نادرًا ما بيكون حفظ تعريفات. اللي قدامك عايز يشوف بتفكر إزاي لما حاجة تقع. الإجابات هنا قصيرة عن قصد: قول الفكرة، وبعدها مثال من شغلك.

## أسئلة Linux والشبكات

**1. السيرفر بطيء، تبدأ منين؟**
`uptime` للـ load، وبعدين `top` للمعالج والذاكرة، و`df -h` للمساحة، و`iostat` للقرص. أحدد المورد المخنوق الأول، وبعدين أدور على الـ process.

**2. إيه الفرق بين process و thread؟**
الـ process ليه ذاكرة مستقلة. الـ threads جوه نفس الـ process بتشارك الذاكرة، فأخف بس محتاجة تنسيق.

**3. القرص مليان بس مش لاقي ملفات كبيرة، ليه؟**
ممكن يكون ملف اتمسح ولسه process فاتحه. بلاقيه بـ `lsof +L1` وأعمل restart للـ service. أو الـ inodes خلصت وبتبان في `df -i`.

**4. يعني إيه load average؟**
متوسط عدد العمليات اللي شغالة أو مستنية المعالج أو القرص، في آخر دقيقة و5 و15. بقارنه بعدد الـ cores.

**5. إيه اللي بيحصل لما تكتب عنوان موقع في المتصفح؟**
DNS يرجّع IP، وبعدين TCP connection، وبعدين TLS handshake، وبعدين HTTP request بيوصل غالبًا لـ load balancer ومنه للتطبيق. راجع [أساسيات الشبكات](/blog/networking-for-devops).

## أسئلة Git و CI/CD

**6. الفرق بين merge و rebase؟**
الـ merge بيحافظ على التاريخ زي ما حصل. الـ rebase بيعيد كتابة الـ commits فوق آخر نسخة. ما بعملش rebase لـ branch حد تاني شغال عليه.

**7. الفرق بين Continuous Delivery و Continuous Deployment؟**
في الأولى كل نسخة جاهزة للنشر بس محتاجة موافقة. في التانية بتنزل لوحدها لو عدت الاختبارات.

**8. تحط الـ secrets فين؟**
في secret manager زي Vault أو AWS Secrets Manager. عمرها ما تبقى في الكود ولا في الـ image. والأفضل صلاحيات مؤقتة زي [OIDC](/blog/github-actions-oidc).

**9. pipeline بياخد 40 دقيقة، تسرّعه إزاي؟**
أقيس الأول أنهي stage أبطأ. بعدها caching للـ dependencies، وتشغيل الاختبارات بالتوازي، وترتيب الـ Docker layers.

**10. إيه هي rolling و blue/green و canary؟**
الـ rolling بيبدّل النسخ بالتدريج. الـ blue/green فيه بيئتين وبننقل الـ traffic مرة واحدة. الـ canary بيبعت نسبة صغيرة للنسخة الجديدة ويراقب.

## أسئلة Docker

**11. الفرق بين image و container؟**
الـ image قالب ثابت للقراءة. الـ container نسخة شغالة منه وفوقها طبقة كتابة.

**12. الفرق بين CMD و ENTRYPOINT؟**
الـ `ENTRYPOINT` هو الأمر الأساسي، والـ `CMD` قيم افتراضية تتغير بسهولة وقت التشغيل.

**13. container بيقفل أول ما يشتغل، ليه؟**
لأن الـ process الرئيسي خلص أو وقع. أشوف `docker logs` و exit code في `docker ps -a`.

**14. إزاي تصغّر image؟**
Multi-stage build و base image صغيرة و `.dockerignore`. شوف [المثال العملي](/blog/docker-image-size).

## أسئلة Kubernetes

**15. إيه اللي بيحصل لما تعمل kubectl apply؟**
الـ API server بيتحقق ويحفظ الحالة المطلوبة في etcd. الـ controllers بتنشئ الـ pods، والـ scheduler يختار node، والـ kubelet يشغّل الـ container.

**16. الفرق بين Deployment و StatefulSet؟**
الـ Deployment للتطبيقات اللي نسخها زي بعض. الـ StatefulSet لكل pod فيه اسم ثابت و volume خاص، زي قواعد البيانات.

**17. pod حالته Pending، تعمل إيه؟**
`kubectl describe pod` وأقرا الـ Events. غالبًا مفيش موارد كفاية، أو taint، أو PVC مش متوصل.

**18. الفرق بين requests و limits؟**
الـ requests اللي الـ scheduler بيحجز على أساسه. الـ limits أقصى استهلاك. لو عدى الذاكرة بيحصل OOMKilled، ولو عدى الـ CPU بيتباطأ.

**19. الفرق بين liveness و readiness؟**
الأول بيعمل restart، والتاني بيوقف الـ traffic بس. [الشرح بالتفصيل](/blog/k8s-probes).

## أسئلة Terraform و Ansible

**20. إيه هو Terraform state؟**
خريطة بتربط الكود بالموارد الحقيقية. لازم يكون [remote ومقفول](/blog/terraform-state).

**21. حد غيّر مورد بإيده من الـ console، هيحصل إيه؟**
ده drift، وهيبان في `terraform plan`. يا نرجّع المورد للكود، يا نحدّث الكود لو التغيير مقصود.

**22. يعني إيه idempotent؟**
تشغّل نفس الـ playbook كذا مرة والنتيجة واحدة، من غير تغيير لو الحالة مظبوطة.

## سيناريوهات لازم تجهّزها

**23. بعد deploy مباشرة نسبة الأخطاء زادت. تعمل إيه؟**
أرجع للنسخة اللي قبلها الأول عشان المستخدم، وبعدين أدور على السبب في هدوء. التحقيق مش قبل الـ rollback.

**24. الموقع مش بيفتح لعميل واحد بس.**
يبقى المشكلة غالبًا في الطريق: DNS عنده، أو firewall، أو الـ region. بطلب منه نتيجة `nslookup` و `curl -v`.

**25. احكي عن عطل اتسببت فيه.**
السؤال ده عن الأمانة والتعلم. احكي إيه اللي حصل، وإزاي اتصلح، وإيه اللي اتغير عشان ما يتكررش.

## إزاي تتدرب قبل المقابلة

![خطوات الإجابة على سؤال troubleshooting في إنترفيو DevOps](/assets/blog/diagrams/devops-interview-questions.webp)

اكسر حاجة بإيدك وصلّحها: امسح Service، حط image اسمها غلط، املا القرص. وبعدين احكي بصوت عالي بالترتيب ده: الأعراض، الفرضية، الفحص، السبب، الحل، والمنع.

> لو مش عارف إجابة، قول "مش متأكد، بس هبدأ أدور من هنا". دي إجابة أقوى بكتير من اختراع معلومة.
