---
slug: kubernetes-hpa
kind: lesson
tag: Kubernetes
icon: wheel
title: شرح Kubernetes HPA: التطبيق يكبر ويصغر لوحده
seo_title: شرح HPA: autoscaling في Kubernetes
excerpt: ملف HPA كامل، والمعادلة اللي بيحسب بيها، وليه بيظهر unknown، وإزاي تمنع التذبذب، وإمتى تحتاج KEDA.
published_at: 2025-06-20
---
الساعة 8 بالليل الزيارات بتتضاعف، والفجر مفيش حد. بدل ما تدفع في أقصى حمل طول اليوم، الـ HorizontalPodAutoscaler بيغيّر عدد الـ pods حسب الاستخدام.

## قبل ما تبدأ

1. **metrics-server متسطب:** جرّب `kubectl top pods`. لو مش شغال، سطّبه.
2. **التطبيق عنده CPU requests.** النسبة بتتحسب منها. التفاصيل في [requests و limits](/blog/kubernetes-requests-limits).
3. **التطبيق stateless:** مفيش sessions أو ملفات متخزنة جوه الـ pod.

## الملف

```yaml
apiVersion: autoscaling/v2
kind: HorizontalPodAutoscaler
metadata:
  name: api
spec:
  scaleTargetRef:
    apiVersion: apps/v1
    kind: Deployment
    name: api
  minReplicas: 2
  maxReplicas: 10
  metrics:
    - type: Resource
      resource:
        name: cpu
        target:
          type: Utilization
          averageUtilization: 60
  behavior:
    scaleDown:
      stabilizationWindowSeconds: 300
```

وشيل `replicas` من ملف الـ Deployment، وإلا كل `apply` هيرجّع العدد القديم ويتخانق مع الـ HPA.

## بيحسبها إزاي؟

```text
العدد المطلوب = العدد الحالي × الاستخدام الحالي ÷ الهدف
```

2 pods عند 142% والهدف 60%: الناتج 4.7، بيتقرب لفوق فيبقى 5.

## جرّبه

```bash
kubectl run load --rm -it --image=busybox:1.36 -- \
  sh -c "while true; do wget -qO- http://api >/dev/null; done"
kubectl get hpa api -w
```

## TARGETS بتقول unknown؟

```bash
kubectl describe hpa api
```

- مفيش metrics-server.
- container واحد في الـ pod مالوش requests، حتى لو sidecar.
- الـ pods لسه جديدة، استنى دقيقة.

## الـ pods زادت والموقع لسه بطيء

1. **الـ nodes اتملت:** الـ pods الجديدة `Pending`. محتاج Cluster Autoscaler أو Karpenter يزود سيرفرات.
2. **التطبيق بيقوم في دقيقتين:** التوسيع هيوصل متأخر. قلل وقت التشغيل، أو زوّد `minReplicas`.
3. **العنق في الداتابيز:** pods أكتر معناها اتصالات أكتر، وده بيزود المشكلة. الحل connection pool أو تحسين الـ query.

## CPU مش دايمًا المقياس الصح

worker بيقرا من queue ممكن الـ CPU بتاعه يبقى 5% والطابور فيه 50 ألف رسالة. هنا محتاج تكبّر على حجم الطابور. **KEDA** بيعمل ده مع SQS و Kafka و RabbitMQ وغيرهم، وكمان بيقدر ينزّل العدد لصفر لما مفيش شغل.

## نصايح

- `minReplicas: 2` على الأقل على production، عشان لو node وقعت.
- هدف بين 50% و 70%، وسيب مساحة للزيادة المفاجئة.
- ما تستخدمش HPA و VPA على نفس المقياس، لأنهم هيتخانقوا.
