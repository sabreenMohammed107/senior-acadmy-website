---
slug: kubernetes-jobs-cronjobs
kind: lesson
tag: Kubernetes
icon: wheel
title: شرح Kubernetes Jobs و CronJobs: مهام بتخلص ومهام بتتكرر
seo_title: شرح Kubernetes CronJob و Job بالعربي
excerpt: ملف CronJob جاهز لـ backup، والتوقيت والمنطقة الزمنية، ومنع التداخل، وليه الـ job بتفضل شغالة بعد ما تخلص.
published_at: 2025-09-17
---
مش كل حاجة سيرفر شغال طول الوقت. فيه مهام بتبدأ وتخلص: backup، أو تقرير، أو تحديث داتا. دي مكانها Job، ولو بتتكرر CronJob.

## Job مرة واحدة

```yaml
apiVersion: batch/v1
kind: Job
metadata:
  name: import-products
spec:
  backoffLimit: 3
  activeDeadlineSeconds: 1800
  ttlSecondsAfterFinished: 86400
  template:
    spec:
      restartPolicy: Never
      containers:
        - name: import
          image: my-api:1.4.0
          command: ["python", "manage.py", "import_products"]
```

- `backoffLimit`: كام محاولة قبل ما يستسلم.
- `activeDeadlineSeconds`: أقصى وقت، عشان ما تعلقش للأبد.
- `ttlSecondsAfterFinished`: تتمسح لوحدها بعد يوم.
- `restartPolicy` لازم `Never` أو `OnFailure`. مع `Never` كل محاولة pod جديدة، فتقدر تقرا لوج كل فشل.

## CronJob بيتكرر

```yaml
apiVersion: batch/v1
kind: CronJob
metadata:
  name: db-backup
spec:
  schedule: "0 3 * * *"
  timeZone: "Africa/Cairo"
  concurrencyPolicy: Forbid
  startingDeadlineSeconds: 600
  successfulJobsHistoryLimit: 3
  failedJobsHistoryLimit: 3
  jobTemplate:
    spec:
      backoffLimit: 2
      template:
        spec:
          restartPolicy: Never
          containers:
            - name: backup
              image: postgres:17
              command: ["sh", "-c", "pg_dump \"$DATABASE_URL\" -Fc -f /backup/$(date +%F).dump"]
              envFrom:
                - secretRef:
                    name: db
              volumeMounts:
                - { name: backup, mountPath: /backup }
          volumes:
            - name: backup
              persistentVolumeClaim:
                claimName: backup
```

`timeZone` مهمة: من غيرها الميعاد بيتحسب بتوقيت الـ controller، وغالبًا UTC.

## التداخل

| `concurrencyPolicy` | لو القديمة لسه شغالة |
|---|---|
| `Allow` | يشغّل التانية معاها (الافتراضي) |
| `Forbid` | يعدّي المرة دي |
| `Replace` | يقفل القديمة ويبدأ الجديدة |

للـ backup والتقارير استخدم `Forbid`.

## جرّب من غير ما تستنى الفجر

```bash
kubectl create job test-backup --from=cronjob/db-backup
kubectl logs -f job/test-backup
```

## الـ job مش راضية تخلص

غالبًا فيها sidecar، زي service mesh، لسه شغال بعد ما الشغل الأساسي خلص. في Kubernetes الحديث، اكتب الـ sidecar كـ init container بـ `restartPolicy: Always`، وهيتقفل لوحده.

## لازم تتعاد بأمان

Kubernetes ممكن يشغّل نفس المهمة مرتين في حالات نادرة. خلي الكود يستحمل التكرار: لو المهمة بتبعت إيميلات، سجّل مين اتبعتله قبل ما تبعت تاني.

## اعرف لو فشلت

CronJob بيفشل في صمت. لو عندك Prometheus ومعاه kube-state-metrics:

```promql
time() - kube_cronjob_status_last_successful_time{cronjob="db-backup"} > 93600
```

ده alert لو مفيش نجاح من 26 ساعة. وأحسن من alert على الفشل، لأنه بيمسك كمان حالة إن المهمة ما اشتغلتش أصلًا.
