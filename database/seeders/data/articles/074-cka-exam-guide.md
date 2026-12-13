---
slug: cka-exam-guide
kind: article
tag: Kubernetes
icon: wheel
title: دليل امتحان CKA بالعربي: تحضّر إزاي وتعدّي من أول مرة
seo_title: دليل امتحان CKA بالعربي وخطة المذاكرة
excerpt: شكل الامتحان، وتوزيع المواضيع، وخطة 8 أسابيع، وإعدادات بتوفر وقت، وأخطاء بتضيّع درجات سهلة.
published_at: 2026-03-27
---
الـ CKA مختلف عن معظم الشهادات: مفيش اختيار من متعدد. بيدوك terminal و clusters حقيقية ومهام، والتصحيح على اللي اتنفذ فعلًا. عشان كده أصحاب الشغل بيحترموها.

## شكل الامتحان

- عملي بالكامل، أونلاين، وفيه مراقب بالكاميرا.
- ساعتين، وفيهم تقريبًا 15 لـ 20 مهمة.
- النجاح من 66%.
- مسموح تفتح توثيق Kubernetes الرسمي وإنت بتحل.

> التفاصيل والسعر والإصدار بيتغيروا. راجع صفحة CNCF الرسمية قبل ما تحجز.

## توزيع المواضيع

| الموضوع | الوزن التقريبي |
|---|---|
| Troubleshooting | 30% |
| Cluster Architecture والتسطيب | 25% |
| Services و Networking | 20% |
| Workloads و Scheduling | 15% |
| Storage | 10% |

تلت الامتحان تصليح أعطال، ومعظم الناس بتذاكره آخر حاجة.

## خطة 8 أسابيع

ساعة ونص في اليوم:

1. **1 و 2:** Pods و Deployments و [Services](/blog/kubernetes-service-types) و [ConfigMaps](/blog/configmap-vs-secret)، وكلهم من الـ terminal.
2. **3:** [التخزين](/blog/kubernetes-persistent-volumes) والـ scheduling: taints و affinity و [الموارد](/blog/kubernetes-requests-limits).
3. **4:** [RBAC](/blog/kubernetes-rbac) و [Network Policies](/blog/kubernetes-network-policy) و [Ingress و Gateway API](/blog/kubernetes-ingress).
4. **5:** سطّب cluster بـ kubeadm من الصفر، وحدّثه، واعمل backup ورجوع لـ etcd.
5. **6:** اكسر وصلّح: وقّف kubelet، وغلّط في ملف static pod، وغيّر بورت.
6. **7 و 8:** امتحانات تجريبية بالوقت. تذكرة الامتحان بيبقى معاها محاكاة من killer.sh، وهي أصعب من الحقيقي.

## السرعة

```bash
alias k=kubectl
export do="--dry-run=client -o yaml"
k create deploy web --image=nginx --replicas=3 $do > web.yaml
k expose deploy web --port=80 $do > svc.yaml
```

ما تكتبش YAML من الصفر أبدًا. ولّده وعدّل فيه. واللي مش بيتولد، زي NetworkPolicy و PV، انسخه من التوثيق، واعرف مكان كل صفحة قبل الامتحان.

وفي vim حط: `set et ts=2 sw=2`.

## غلطات بتضيّع درجات

- **نسيت تغيّر الـ context.** كل سؤال في أوله أمر، نفذه دايمًا.
- **namespace غلط.** الحل صح والدرجة صفر.
- **وقفت 20 دقيقة على سؤال صعب.** علّمه وكمّل. الأسئلة السهلة كتير.
- **ما اتأكدتش.** بعد كل سؤال: `k get` وشوف النتيجة.

## CKA ولا CKAD؟

- **CKA** لو شغلك إدارة الـ cluster: DevOps و SRE و platform.
- **CKAD** لو إنت مطور بينزّل على cluster غيرك بيديره.

## قبل ما تدفع

الشهادة لوحدها مش بتشغّل حد. ذاكرها مع مشروع حقيقي تحكي عنه في الإنترفيو، وشوف [أفكار مشاريع DevOps](/blog/devops-projects-portfolio). ولو لسه بتبدأ، خلص [درس Kubernetes](/blog/kubernetes-tutorial) الأول.
