---
slug: terraform-environments
kind: article
tag: Terraform
icon: layers
title: تنظيم dev و staging و prod في Terraform: workspaces ولا فولدرات؟
seo_title: تنظيم بيئات Terraform: workspaces ولا folders
excerpt: مقارنة الطريقتين، وشكل مشروع عملي، وليه production لازم يبقى في state وحساب لوحده.
published_at: 2025-09-12
---
عندك dev و staging و production. عايزهم شبه بعض، بس غلطة في dev ما توصلش لـ production أبدًا. فيه طريقتين مشهورتين.

## الطريقة 1: workspaces

```bash
terraform workspace new dev
terraform workspace select prod
terraform apply -var-file=prod.tfvars
```

نفس الكود، و state منفصل لكل workspace.

**المشكلة:** مفيش حاجة في الملفات بتقولك إنت فين. نسيت `select prod`؟ أو اخترت prod ومررت `dev.tfvars`؟ الأمر هيتنفذ عادي. وكمان الكل في نفس الـ backend ونفس الصلاحيات.

مناسبة لبيئات مؤقتة متطابقة، زي بيئة لكل PR.

## الطريقة 2: فولدر لكل بيئة

```text
infra/
  modules/
    network/
    service/
  envs/
    dev/
      main.tf  backend.tf
    prod/
      main.tf  backend.tf
```

`envs/prod/main.tf`:

```hcl
module "network" {
  source = "../../modules/network"
  cidr   = "10.20.0.0/16"
}

module "api" {
  source    = "../../modules/service"
  name      = "api"
  replicas  = 4
  subnet_ids = module.network.private_subnet_ids
}
```

## المقارنة

| | Workspaces | فولدرات |
|---|---|---|
| تكرار كود | مفيش | شوية |
| واضح إنت فين | لأ | أيوه، من المسار |
| backend وصلاحيات مختلفة | صعب | سهل |
| بيئات مختلفة عن بعض | `if` كتير | طبيعي |
| تجرب إصدار module جديد على dev الأول | لأ | أيوه |

**رأيي:** فولدرات للبيئات الدايمة. التكرار البسيط تمن رخيص قصاد الوضوح.

## افصل الحسابات

الأهم من تنظيم الفولدرات: production في AWS account لوحده. ساعتها حتى لو غلطت، صلاحياتك في dev مش هتوصل:

```hcl
provider "aws" {
  region              = "eu-west-1"
  allowed_account_ids = ["222222222222"]
}
```

`allowed_account_ids` سطر رخيص جدًا: لو داخل بحساب غلط، Terraform هيرفض يشتغل.

## قسّم الـ state كمان

state واحد فيه كل حاجة بيبقى بطيء، وأي غلطة ممكن توصل للداتابيز. قسّم حسب سرعة التغيير:

```text
envs/prod/
  network/     # changes yearly
  data/        # rds, s3: careful
  services/    # changes daily
```

وعشان طبقة تقرا من التانية، استخدم data sources بالـ tags، أو `terraform_remote_state`.

## في الـ CI

- الـ PR يعمل `plan` لكل بيئة اتغيرت ويكتب النتيجة في تعليق.
- الدمج يعمل `apply` على dev لوحده.
- production محتاج موافقة، وبينفذ نفس ملف الـ plan اللي اتراجع:

```bash
terraform plan -out=tfplan -input=false
terraform apply tfplan
```

## قاعدة أخيرة

لو staging مختلفة عن production في حاجات كتير، الاختبار عليها مالوش معنى. خلي الفرق في **الحجم والعدد**، مش في **الشكل**. وكل المشترك مكانه [modules](/blog/terraform-modules).
