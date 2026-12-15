---
slug: kubernetes-persistent-volumes
kind: lesson
tag: Kubernetes
icon: wheel
title: شرح PV و PVC و StorageClass في Kubernetes ببساطة
seo_title: شرح PV و PVC و StorageClass بالعربي
excerpt: مين بيعمل إيه في التخزين، والفرق بين ReadWriteOnce و ReadWriteMany، وإزاي تكبّر الديسك وتحمي الداتا من المسح.
published_at: 2025-07-03
---
الـ pod بتيجي وتروح، والداتا لازم تفضل. Kubernetes بيفصل "أنا محتاج 20 جيجا" عن "الـ 20 جيجا دي جاية منين".

## التلات كلمات

- **PVC:** الطلب. بيكتبه صاحب التطبيق: "عايز 20 جيجا".
- **PV:** الديسك الحقيقي اللي اتحجز.
- **StorageClass:** الكتالوج. بيقول الديسك يتعمل إزاي: SSD ولا عادي، وعلى أنهي كلاود.

لما تكتب PVC، الـ StorageClass بيعمل الـ PV لوحده. إنت مش محتاج تكتب PV بإيدك غير في حالات خاصة.

## مثال

```yaml
apiVersion: v1
kind: PersistentVolumeClaim
metadata:
  name: uploads
spec:
  accessModes: [ReadWriteOnce]
  storageClassName: gp3
  resources:
    requests:
      storage: 20Gi
```

وفي الـ pod:

```yaml
volumeMounts:
  - name: uploads
    mountPath: /app/uploads
volumes:
  - name: uploads
    persistentVolumeClaim:
      claimName: uploads
```

## accessModes: أكتر حاجة بتلخبط

| الوضع | معناه | مثال |
|---|---|---|
| `ReadWriteOnce` | **node** واحدة تقدر تستخدمه | EBS |
| `ReadWriteOncePod` | pod واحدة بس | EBS بـ CSI |
| `ReadWriteMany` | كذا node مع بعض | EFS، NFS |

لو عندك Deployment بـ 3 نسخ وبيستخدم PVC من نوع `ReadWriteOnce`، النسخ اللي على node تانية هتقف بـ `Multi-Attach error`. الحل EFS، أو الأحسن إنك تخزن ملفات المستخدمين على [S3](/blog/aws-s3-guide).

ونفس المشكلة بتظهر وقت التحديث: النسخة الجديدة مستنية الديسك، والقديمة ماسكاه. استخدم `strategy: Recreate`.

## كبّر الديسك

لو الـ StorageClass فيها `allowVolumeExpansion: true`:

```bash
kubectl patch pvc uploads -p '{"spec":{"resources":{"requests":{"storage":"50Gi"}}}}'
kubectl get pvc uploads -w
```

التصغير مش ممكن.

## مسحت الـ PVC، الداتا راحت؟

على حسب `reclaimPolicy`:

- `Delete`: الديسك بيتمسح معاه. وده الافتراضي مع معظم الكلاود.
- `Retain`: الديسك بيفضل وإنت تتصرف.

لو عندك داتا مهمة، غيّرها دلوقتي:

```bash
kubectl patch pv <pv-name> -p '{"spec":{"persistentVolumeReclaimPolicy":"Retain"}}'
```

وده مش backup. الـ backup الحقيقي snapshots بـ `VolumeSnapshot`، أو أداة زي Velero، ومعاها تجربة رجوع.

## الـ PVC واقف Pending

1. مفيش StorageClass افتراضي: `kubectl get sc`، ودوّر على كلمة `(default)`.
2. الـ CSI driver مش متسطب. على EKS لازم تضيف EBS CSI بنفسك ومعاه IAM role.
3. `WaitForFirstConsumer`: ده طبيعي. مستني pod تستخدمه عشان يعرف الـ zone.

## emptyDir

للملفات المؤقتة اللي مش مهم تضيع. بيتمسح مع الـ pod:

```yaml
volumes:
  - name: tmp
    emptyDir:
      sizeLimit: 1Gi
```

حط `sizeLimit` دايمًا، عشان pod واحدة ما تملاش ديسك الـ node.
