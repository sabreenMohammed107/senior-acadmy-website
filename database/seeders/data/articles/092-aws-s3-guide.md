---
slug: aws-s3-guide
kind: article
tag: AWS
icon: cloud
title: شرح AWS S3: التخزين والصلاحيات والتكلفة وأخطاء بتسرّب الداتا
seo_title: شرح AWS S3 بالعربي: صلاحيات وتكلفة
excerpt: أوامر الشغل اليومي، و presigned URLs، و versioning و lifecycle، وإزاي تتأكد إن الـ bucket مش مفتوح للعالم.
published_at: 2026-11-14
---
S3 مخزن ملفات مالوش حد. بتدفع على اللي بتخزنه وبتسحبه، ومفيش سيرفر تديره. وهو كمان من أكتر الخدمات اللي بتتسرب منها داتا، والسبب دايمًا إعداد غلط.

## الأساس

- **Bucket:** اسمه لازم يكون فريد على مستوى العالم كله.
- **Object:** الملف، واسمه الكامل هو الـ key. مفيش فولدرات حقيقية، `2025/inv.pdf` ده اسم ملف فيه سلاش.

```bash
aws s3 cp report.pdf s3://shop-docs/2025/
aws s3 ls s3://shop-docs/2025/ --human-readable --summarize
aws s3 sync ./dist s3://shop-web --delete --dryrun
```

`--dryrun` مع `--delete` دايمًا في أول مرة.

## الصلاحيات

سيب **Block Public Access** شغال. لو محتاج حد يوصل لملف، عندك حلول من غير ما تفتح الـ bucket:

**لينك مؤقت:**

```bash
aws s3 presign s3://shop-docs/2025/inv.pdf --expires-in 900
```

اللينك بيشتغل ربع ساعة وبعدها يموت. التطبيق يتأكد إن المستخدم ليه الحق، ويديله اللينك.

**موقع static:** حط CloudFront قدامه، والـ bucket يفضل خاص ويسمح لـ CloudFront بس عن طريق Origin Access Control.

## افحص buckets الحساب

```bash
for b in $(aws s3api list-buckets --query 'Buckets[].Name' --output text); do
  echo "$b: $(aws s3api get-bucket-policy-status --bucket "$b" \
    --query PolicyStatus.IsPublic --output text 2>/dev/null || echo no-policy)"
done
```

## احمي الداتا من المسح

الـ **Versioning** بيحتفظ بكل نسخة. مسحت ملف؟ بيتحط عليه علامة، والنسخة القديمة موجودة:

```bash
aws s3api put-bucket-versioning --bucket shop-docs \
  --versioning-configuration Status=Enabled
```

بس القديم بيتحاسب عليه كمان، فلازم معاه lifecycle.

## الأنواع والتكلفة

| النوع | لإيه |
|---|---|
| Standard | بيتفتح كتير |
| Intelligent-Tiering | مش عارف الاستخدام |
| Standard-IA | مرة كل شهر أو أقل |
| Glacier Instant | نادر، بس لازم يفتح فورًا |
| Deep Archive | أرشيف، بيرجع بعد ساعات |

وانقل أوتوماتيك:

```json
{
  "Rules": [{
    "ID": "archive",
    "Status": "Enabled",
    "Filter": { "Prefix": "logs/" },
    "Transitions": [{ "Days": 30, "StorageClass": "STANDARD_IA" }],
    "Expiration": { "Days": 365 },
    "NoncurrentVersionExpiration": { "NoncurrentDays": 30 },
    "AbortIncompleteMultipartUpload": { "DaysAfterInitiation": 7 }
  }]
}
```

آخر سطر بينضف رفع اتقطع في النص. ده بياخد مساحة وبتدفع فيه، ومش بيظهر في القايمة العادية.

## مشاكل شائعة

- **403 AccessDenied:** صلاحية `ListBucket` على الـ bucket، و `GetObject` على `/*`. التفاصيل في [شرح IAM](/blog/aws-iam-roles-policies). ولو الملف متشفر بـ KMS، محتاج `kms:Decrypt` كمان.
- **CORS error في المتصفح:** محتاج إعداد CORS على الـ bucket نفسه.
- **301 أو PermanentRedirect:** بتكلم region غلط.

S3 مش filesystem. لو تطبيقك محتاج mount مشترك بين سيرفرات، ده شغل EFS.
