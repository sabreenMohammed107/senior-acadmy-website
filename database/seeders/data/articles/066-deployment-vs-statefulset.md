---
slug: deployment-vs-statefulset
kind: article
tag: Kubernetes
icon: wheel
title: الفرق بين Deployment و StatefulSet و DaemonSet وإمتى تستخدم كل واحد
seo_title: الفرق بين Deployment و StatefulSet و DaemonSet
excerpt: جدول مقارنة، وأمثلة من الشغل، وليه الداتابيز محتاجة StatefulSet، وهل تشغّل داتابيز على Kubernetes أصلًا؟
published_at: 2025-11-28
---
التلاتة بيشغلوا pods، والفرق في سؤال واحد: **هل كل نسخة زي التانية بالظبط، ولا كل واحدة ليها شخصية؟**

## المقارنة

| | Deployment | StatefulSet | DaemonSet |
|---|---|---|---|
| الأسماء | عشوائية | ثابتة: `db-0` و `db-1` | عشوائية |
| العدد | إنت بتحدده | إنت بتحدده | واحدة على كل node |
| التخزين | مشترك أو مفيش | ديسك لكل نسخة | ديسك الـ node غالبًا |
| ترتيب التشغيل | كله مع بعض | واحدة ورا التانية | كله مع بعض |
| مثال | API، موقع | داتابيز، Kafka | تجميع لوج، مراقبة |

## Deployment

الاختيار الافتراضي. أي نسخة ممكن تتمسح وتيجي غيرها من غير ما حد ياخد باله. لو تطبيقك بيخزن الـ session في الذاكرة أو الملفات على الديسك بتاعه، ده اللي محتاج يتصلح، مش النوع.

## StatefulSet

لما كل نسخة ليها بياناتها واسمها. `db-0` لو اتمسحت هترجع بنفس الاسم ونفس الديسك:

```yaml
apiVersion: apps/v1
kind: StatefulSet
metadata:
  name: db
spec:
  serviceName: db
  replicas: 3
  selector:
    matchLabels: { app: db }
  template:
    metadata:
      labels: { app: db }
    spec:
      containers:
        - name: db
          image: postgres:17
          volumeMounts:
            - name: data
              mountPath: /var/lib/postgresql/data
  volumeClaimTemplates:
    - metadata:
        name: data
      spec:
        accessModes: [ReadWriteOnce]
        resources:
          requests:
            storage: 20Gi
```

ومع headless service، كل واحدة ليها عنوان: `db-0.db`.

> الـ StatefulSet بيدي أسماء وديسكات ثابتة بس. **مش بيعمل replication.** الملف ده هيشغّل 3 داتابيز منفصلين محدش فيهم عارف التاني.

وخد بالك: لما تمسح الـ StatefulSet، الـ PVCs بتفضل افتراضيًا. ده عشان يحمي الداتا، بس هتفضل تدفع فيها.

## DaemonSet

عايز حاجة واحدة على كل سيرفر: جامع لوج، أو node exporter، أو إضافة شبكة. ولما تضيف node، الـ pod بتنزل عليها لوحدها.

لو مش بتنزل على nodes معينة، غالبًا عليها taint ومحتاجة `tolerations`.

## أشغّل الداتابيز على Kubernetes؟

- **لو عندك خدمة مُدارة زي [RDS](/blog/aws-rds-guide):** استخدمها. الـ backup والتحديث عليهم.
- **لو لازم جوه الـ cluster:** استخدم operator، زي CloudNativePG لـ PostgreSQL. هو اللي بيعرف يعمل replication و failover و backup.
- **StatefulSet بإيدك:** للتعلم وبيئات التجربة.

## طب والشغل اللي بيخلص؟

الأنواع دي كلها للي بيفضل شغال. لو عندك مهمة بتبدأ وتخلص، زي تقرير أو backup، دي [Job أو CronJob](/blog/kubernetes-jobs-cronjobs).
