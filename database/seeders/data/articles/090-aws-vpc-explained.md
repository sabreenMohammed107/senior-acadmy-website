---
slug: aws-vpc-explained
kind: article
tag: AWS
icon: cloud
title: شرح AWS VPC بالعربي: subnets و route tables و NAT من غير لخبطة
seo_title: شرح AWS VPC بالعربي للمبتدئين
excerpt: الفرق الحقيقي بين public و private subnet، وتصميم جاهز تبدأ بيه، وخطوات تشخيص "السيرفر مش واصل للنت".
published_at: 2026-07-17
---
الـ VPC هي شبكتك الخاصة جوه AWS. أي سيرفر أو داتابيز بتعمله بيبقى جواها. ولو فهمت أربع كلمات، هتفهم 90% من مشاكل الاتصال.

## الأربع كلمات

- **Subnet:** جزء من الشبكة في Availability Zone واحدة.
- **Route table:** جدول بيقول: الترافيك اللي رايح للعنوان ده يمشي منين.
- **Internet Gateway:** باب الشبكة على الإنترنت، رايح وجاي.
- **NAT Gateway:** باب خروج بس. السيرفر يقدر ينزّل تحديثات، ومحدش من بره يقدر يبدأ اتصال بيه.

## public ولا private؟

مفيش زرار اسمه public. الفرق سطر واحد في الـ route table:

| | `0.0.0.0/0` رايح على |
|---|---|
| Public subnet | Internet Gateway |
| Private subnet | NAT Gateway، أو مفيش |

وعشان سيرفر يوصل ويتوصله من الإنترنت، محتاج التلاتة: subnet عامة، و public IP، و Security Group تسمح.

## تصميم تبدأ بيه

```text
VPC 10.0.0.0/16
  AZ a: public 10.0.0.0/24   private 10.0.10.0/24
  AZ b: public 10.0.1.0/24   private 10.0.11.0/24
```

- الـ load balancer في الـ public.
- التطبيق والداتابيز في الـ private.
- اتنين AZ على الأقل، عشان لو واحدة وقعت.

ومع Terraform:

```hcl
module "vpc" {
  source  = "terraform-aws-modules/vpc/aws"
  version = "~> 5.0"

  name            = "shop"
  cidr            = "10.0.0.0/16"
  azs             = ["eu-west-1a", "eu-west-1b"]
  public_subnets  = ["10.0.0.0/24", "10.0.1.0/24"]
  private_subnets = ["10.0.10.0/24", "10.0.11.0/24"]

  enable_nat_gateway = true
  single_nat_gateway = true
}
```

## اختار الـ CIDR من الأول

- `/16` للـ VPC بيديك مساحة كبيرة.
- AWS بتاخد 5 عناوين من كل subnet لنفسها.
- ما تستخدمش نفس الأرقام في VPC تانية أو في شبكة الشركة. لو احتجت تربطهم بعدين، التداخل هيمنعك.

## السيرفر مش واصل للنت؟

1. الـ subnet نوعها إيه؟ شوف الـ route table المربوطة بيها فعلًا.
2. public؟ السيرفر ليه public IP؟
3. private؟ الـ NAT موجود **في subnet عامة**؟ دي غلطة مشهورة.
4. الـ Security Group بتسمح بالخروج؟
5. الـ NACL اتغيرت؟ الفرق بينهم في [Security Group و NACL](/blog/security-group-vs-nacl).

وأداة **Reachability Analyzer** في الـ console بتقولك مين اللي مانع بالظبط.

## الـ NAT بتتحاسب عليه

بالساعة، وكمان بكل جيجا تعدّي منه. لو سيرفراتك بتكلم S3 كتير، اعمل **Gateway Endpoint**: مجاني، والترافيك يروح لـ S3 من غير NAT. وفي التجربة `single_nat_gateway` كفاية، بس على production واحد لكل AZ أأمن.

الخطوة الجاية: [صلاحيات IAM](/blog/aws-iam-roles-policies)، لأن الشبكة نص الأمان بس.
