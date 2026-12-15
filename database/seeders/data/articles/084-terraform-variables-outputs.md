---
slug: terraform-variables-outputs
kind: lesson
tag: Terraform
icon: layers
title: شرح Terraform variables و outputs و locals وترتيب الأولوية
seo_title: شرح Terraform variables و tfvars
excerpt: أنواع المتغيرات، و validation بيمنع الغلط، وملفات tfvars، ومين بيكسب لو القيمة مكتوبة في كذا مكان.
published_at: 2026-03-29
---
أول ملف Terraform بيبقى مليان قيم ثابتة. عشان تستخدمه لأكتر من بيئة، القيم دي لازم تبقى مدخلات.

## التلات أنواع

- **variable:** قيمة جاية من بره.
- **local:** قيمة محسوبة جوه الملف.
- **output:** قيمة بتطلع بعد التنفيذ.

```hcl
variable "env" {
  type        = string
  description = "dev or prod"
  validation {
    condition     = contains(["dev", "prod"], var.env)
    error_message = "env must be dev or prod."
  }
}

locals {
  name = "shop-${var.env}"
  tags = {
    Project = "shop"
    Env     = var.env
  }
}

output "db_endpoint" {
  value = aws_db_instance.main.endpoint
}
```

الـ `validation` بتوقف الغلطة قبل ما توصل لـ AWS.

## أنواع القيم

```hcl
variable "instance_count" { type = number }
variable "subnets"        { type = list(string) }
variable "services" {
  type = map(object({
    port = number
    cpu  = optional(number, 256)
  }))
}
```

`optional` بقيمة افتراضية بتخلي المستخدم يكتب المهم بس.

## تديها القيم إزاي؟

`prod.tfvars`:

```hcl
env            = "prod"
instance_count = 3
```

```bash
terraform plan -var-file=prod.tfvars
```

## مين بيكسب؟

من الأضعف للأقوى:

1. `default` جوه الـ variable
2. متغير البيئة `TF_VAR_env`
3. `terraform.tfvars`
4. ملفات `*.auto.tfvars` بالترتيب الأبجدي
5. `-var` و `-var-file` في الأمر، والأخير بيكسب

لو القيمة مش هي اللي متوقعها، امشي على القايمة دي. المفاجأة المعتادة إن `TF_VAR_` أضعف من `terraform.tfvars`.

## الأسرار

```hcl
variable "db_password" {
  type      = string
  sensitive = true
}
```

`sensitive` بيخفيها من الشاشة بس. **هي لسه مكتوبة نص عادي في ملف الـ state.** عشان كده:

- الـ [state](/blog/terraform-state) في S3 متشفر وعليه صلاحيات.
- الأحسن ما تمررش السر أصلًا: خلي RDS يعمله بـ `manage_master_user_password = true` ويحطه في Secrets Manager.
- ما ترفعش ملف tfvars فيه أسرار على Git.

## استخدم الـ output

```bash
terraform output
terraform output -raw db_endpoint
terraform output -json | jq
```

`-raw` مفيدة في الـ scripts: `psql -h "$(terraform output -raw db_host)"`.

## نصايح

- ما تعملش variable لقيمة مش هتتغير. كتر المدخلات بيصعّب القراية.
- قيمة متكررة 3 مرات مكانها `locals`.
- اكتب `description` دايمًا، و `terraform-docs` هيعمل منها README.
- لو الأمر وقف وسألك عن قيمة في الـ CI، ضيف `-input=false` عشان يفشل بوضوح بدل ما يعلّق.
