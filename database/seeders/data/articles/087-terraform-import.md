---
slug: terraform-import
kind: lesson
tag: Terraform
icon: layers
title: شرح Terraform import: دخّل موارد AWS الموجودة تحت Terraform
seo_title: شرح Terraform import خطوة بخطوة
excerpt: استخدم import block وخلي Terraform يكتب الكود بدالك، وإزاي تتأكد إن مفيش حاجة هتتغير أو تتمسح.
published_at: 2025-07-06
---
السيرفرات والـ buckets موجودة من زمان، ومعمولة بالإيد من الـ console. عايز تنقلها لـ Terraform من غير ما تتعمل من جديد. ده شغل `import`.

## الفكرة

Terraform عنده تلات حاجات لازم يتفقوا:

- **الكود:** اللي إنت عايزه.
- **الـ state:** اللي هو فاكره.
- **الواقع:** اللي على AWS.

المورد موجود في الواقع بس. الـ import بيضيفه للـ state، والكود لازم يوصفه زي ما هو.

## الطريقة الحديثة: import block

من إصدار 1.5:

```hcl
import {
  to = aws_s3_bucket.uploads
  id = "shop-uploads"
}
```

وخلي Terraform يكتب الكود:

```bash
terraform plan -generate-config-out=generated.tf
```

هيطلع ملف فيه كل الخصائص. راجعه، وشيل القيم الفاضية والافتراضية، وانقله لملفاتك. وبعدين:

```bash
terraform plan
```

لازم تشوف:

```text
Plan: 1 to import, 0 to add, 0 to change, 0 to destroy.
```

> لو فيه `change` أو `destroy`، ما تعملش apply. معناها إن الكود مختلف عن الواقع. عدّل الكود لحد ما يطلع صفر.

وبعد الـ `apply` امسح الـ `import` block.

## الـ id بيبقى إيه؟

مختلف لكل نوع. آخر صفحة كل resource في التوثيق فيها قسم Import:

| المورد | الـ id |
|---|---|
| S3 bucket | اسمه |
| EC2 | `i-0abc...` |
| Security group | `sg-0abc...` |
| IAM role | اسمه |
| RDS | الـ identifier |

## الطريقة القديمة

```bash
terraform import aws_s3_bucket.uploads shop-uploads
```

بتغيّر الـ state فورًا من غير plan، ومش بتكتب كود. استخدمها لو إصدارك قديم بس.

## خطة لنقل بنية كاملة

1. خد نسخة من الـ state: `terraform state pull > backup.tfstate`.
2. ابدأ بحاجة بسيطة ومش خطيرة، زي S3 bucket.
3. انقل مجموعة صغيرة في كل PR: الشبكة، وبعدها الـ security groups، وبعدها السيرفرات.
4. الداتابيز آخر حاجة، ومعاها حماية:

```hcl
lifecycle {
  prevent_destroy = true
}
```

5. بعد كل مجموعة، اقفل التعديل من الـ console بالصلاحيات، وإلا الفرق هيرجع.

## مشاكل متوقعة

- **الـ plan بيطلع فروق مش بتخلص:** قيم AWS بتحطها لوحدها. اكتبها زي ما هي، أو `ignore_changes` لو مش فارقة.
- **المورد متقسم لكذا resource:** الـ S3 مثلًا، الـ versioning والتشفير كل واحد لوحده ومحتاج import لوحده.
- **resource already managed:** متسجل قبل كده. شوف `terraform state list`.

## عايز العكس؟

تشيل مورد من Terraform من غير ما تمسحه من AWS:

```hcl
removed {
  from = aws_s3_bucket.uploads
  lifecycle {
    destroy = false
  }
}
```

لو لسه مش واثق من فكرة الـ state، ابدأ من [شرح Terraform state](/blog/terraform-state).
