---
slug: terraform-modules
kind: lesson
tag: Terraform
icon: layers
title: شرح Terraform modules: اكتب البنية مرة واستخدمها كذا مرة
seo_title: شرح Terraform modules بالعربي
excerpt: اعمل module من الصفر، وثبّت الإصدار، ومتى الـ module فكرة وحشة، وإزاي تنقل موارد موجودة من غير ما تتمسح.
published_at: 2025-10-22
---
كتبت 60 سطر لـ S3 bucket مظبوط: تشفير، ومنع الوصول العام، و versioning. وبعدين احتجت واحد تاني. بدل النسخ، اعمل module.

## يعني إيه module؟

فولدر فيه ملفات `.tf`. ليه مدخلات (variables) ومخرجات (outputs)، زي function بالظبط. وأي مشروع Terraform هو أصلًا module اسمه root.

## اعمل واحد

`modules/bucket/variables.tf`:

```hcl
variable "name" {
  type        = string
  description = "Bucket name, unique across AWS"
}

variable "versioning" {
  type    = bool
  default = true
}
```

`modules/bucket/main.tf`:

```hcl
resource "aws_s3_bucket" "this" {
  bucket = var.name
}

resource "aws_s3_bucket_public_access_block" "this" {
  bucket                  = aws_s3_bucket.this.id
  block_public_acls       = true
  block_public_policy     = true
  ignore_public_acls      = true
  restrict_public_buckets = true
}

resource "aws_s3_bucket_versioning" "this" {
  bucket = aws_s3_bucket.this.id
  versioning_configuration {
    status = var.versioning ? "Enabled" : "Suspended"
  }
}
```

`modules/bucket/outputs.tf`:

```hcl
output "arn" {
  value = aws_s3_bucket.this.arn
}
```

## استخدمه

```hcl
module "uploads" {
  source = "./modules/bucket"
  name   = "shop-uploads"
}

module "logs" {
  source     = "./modules/bucket"
  name       = "shop-logs"
  versioning = false
}
```

وتاخد المخرج بـ `module.uploads.arn`. أي module جديد محتاج `terraform init` الأول.

## ثبّت الإصدار

لو الـ module في repo لوحده، أو من الـ registry:

```hcl
module "vpc" {
  source  = "terraform-aws-modules/vpc/aws"
  version = "~> 5.0"
}

module "bucket" {
  source = "git::https://github.com/org/tf-modules.git//bucket?ref=v1.2.0"
}
```

من غير رقم، تعديل حد في الـ module هيغيّر بنيتك من غير ما تعرف.

## انقل موارد موجودة لجوه module

لو نقلت الكود بس، Terraform هيشوف إن القديم اتمسح وفيه جديد، وهيمسح الـ bucket! قوله إنه نفسه:

```hcl
moved {
  from = aws_s3_bucket.uploads
  to   = module.uploads.aws_s3_bucket.this
}
```

وشوف الـ plan. لازم يقول `has moved` من غير أي destroy.

## إمتى ما تعملش module؟

- هتستخدمه مرة واحدة.
- بيغلّف resource واحد من غير ما يضيف حاجة.
- لو لقيت نفسك بتضيف variable لكل اختيار في الـ resource الأصلي، إنت بس بتعيد كتابة الـ provider بشكل أصعب.

## module كويس بيبقى

1. بيمثل فكرة واحدة مفهومة: "bucket آمن"، "خدمة ويب".
2. مدخلاته قليلة، وافتراضياته آمنة.
3. كل variable ليها `description`.
4. فيه مثال استخدام في README.
5. مفيهوش `provider` جواه. المستخدم هو اللي بيحدده.

الخطوة الجاية: تستخدم نفس الـ modules لكذا بيئة في [تنظيم بيئات Terraform](/blog/terraform-environments).
