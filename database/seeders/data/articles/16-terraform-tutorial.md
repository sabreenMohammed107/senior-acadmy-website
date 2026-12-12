---
slug: terraform-tutorial
kind: lesson
tag: Terraform
icon: layers
title: شرح Terraform بالعربي: ابني أول سيرفر على AWS بالكود
seo_title: شرح Terraform بالعربي للمبتدئين على AWS
excerpt: يعني إيه Infrastructure as Code، وإزاي تكتب providers و resources و variables و outputs، وتستخدم plan و apply بأمان، وتنظّم مشروعك.
published_at: 2026-12-13
---
لو عملت سيرفر من الـ AWS Console بعشرين ضغطة، هتعرف تعمل واحد زيه بالظبط بعد شهر؟ Terraform بيخليك تكتب البنية كلها في ملفات، وتراجعها في Git، وتعيد إنشاءها بنفس الشكل كل مرة. ده معنى **Infrastructure as Code**.

## Terraform بيشتغل إزاي؟

![دورة عمل Terraform من init إلى plan ثم apply مع الـ state](/assets/blog/diagrams/terraform-tutorial.webp)

1. **تكتب** الحالة اللي عايزها في ملفات `.tf`.
2. **`terraform init`** ينزّل الـ provider بتاع AWS أو غيره.
3. **`terraform plan`** يقارن الكود بالواقع ويقولك هيعمل إيه.
4. **`terraform apply`** ينفذ بعد موافقتك.
5. يسجّل النتيجة في ملف الـ **state**.

## قبل ما تبدأ

محتاج [Terraform CLI](https://developer.hashicorp.com/terraform/install)، وحساب AWS، وصلاحيات متظبطة بـ `aws configure sso` أو profile. ما تكتبش مفاتيح جوه الملفات أبدًا.

> المثال ده بينشئ موارد حقيقية ممكن يبقى ليها تكلفة. اعمل `terraform destroy` أول ما تخلص، وحط budget alert على الحساب.

## الكود: سيرفر ويب كامل

ملف `main.tf`:

```hcl
terraform {
  required_version = ">= 1.10"
  required_providers {
    aws = {
      source  = "hashicorp/aws"
      version = "~> 6.0"
    }
  }
}

provider "aws" {
  region = var.region
  default_tags {
    tags = { Project = "web-lab", ManagedBy = "terraform" }
  }
}

data "aws_ssm_parameter" "al2023" {
  name = "/aws/service/ami-amazon-linux-latest/al2023-ami-kernel-default-x86_64"
}

resource "aws_security_group" "web" {
  name_prefix = "web-"

  ingress {
    description = "HTTP"
    from_port   = 80
    to_port     = 80
    protocol    = "tcp"
    cidr_blocks = ["0.0.0.0/0"]
  }

  egress {
    from_port   = 0
    to_port     = 0
    protocol    = "-1"
    cidr_blocks = ["0.0.0.0/0"]
  }
}

resource "aws_instance" "web" {
  ami                    = data.aws_ssm_parameter.al2023.value
  instance_type          = var.instance_type
  vpc_security_group_ids = [aws_security_group.web.id]

  user_data = <<-EOT
    #!/bin/bash
    dnf install -y nginx
    systemctl enable --now nginx
  EOT

  metadata_options {
    http_tokens = "required"
  }
}
```

ملف `variables.tf`:

```hcl
variable "region" {
  type    = string
  default = "eu-central-1"
}

variable "instance_type" {
  type    = string
  default = "t3.micro"
}
```

وملف `outputs.tf`:

```hcl
output "url" {
  value = "http://${aws_instance.web.public_ip}"
}
```

المثال بيستخدم الـ default VPC في الـ region. لو حسابك مفيهوش واحدة، لازم تعمل VPC و subnet الأول.

## شغّله

```bash
terraform init
terraform fmt
terraform validate
terraform plan -out=tfplan
terraform apply tfplan
```

## اقرا الـ plan قبل أي apply

| العلامة | المعنى |
|---|---|
| `+` | هينشئ مورد جديد |
| `~` | هيعدّل مكانه |
| `-` | هيمسح |
| `-/+` | **هيمسح وينشئ من جديد** |

العلامة الأخيرة هي اللي توقف عندها. لو ظهرت على داتابيز، يبقى البيانات في خطر. ممكن تحمي المورد المهم:

```hcl
lifecycle {
  prevent_destroy = true
}
```

## الـ state: أهم ملف في المشروع

Terraform بيعرف موارده من ملف الـ state. على جهازك ينفع للتعلم بس. مع الفريق حطه في S3:

```hcl
terraform {
  backend "s3" {
    bucket       = "my-company-tfstate"
    key          = "web/prod.tfstate"
    region       = "eu-central-1"
    encrypt      = true
    use_lockfile = true
  }
}
```

`use_lockfile` بيمنع اتنين يعملوا apply مع بعض، ومن غير جدول DynamoDB اللي كنا بنحتاجه زمان. السبب بالتفصيل في [مقال الـ state](/blog/terraform-state).

## نظّم المشروع لما يكبر

```text
infra/
  modules/
    network/
    web/
  envs/
    staging/
    prod/
```

الـ **module** كود بتعيد استخدامه بقيم مختلفة. ابدأ من غيره، واعمله لما تلاقي نفسك بتكرر.

## أخطاء المبتدئين

- تعديل المورد من الـ console بعد ما Terraform عمله، فيحصل drift.
- رفع `.tfstate` على Git، وفيه ممكن تلاقي باسوردات.
- `apply -auto-approve` من غير قراءة الـ plan.
- state واحد لكل الشركة، وأي غلطة تأثر على الكل.

## أسئلة شائعة

### الفرق بين Terraform و Ansible؟

Terraform بينشئ البنية نفسها: شبكات وسيرفرات. [Ansible](/blog/ansible-tutorial) بيظبط اللي جوه السيرفر. بيتستخدموا مع بعض كتير.

### يعني إيه OpenTofu؟

نسخة مفتوحة المصدر متفرعة من Terraform بعد تغيير الرخصة في 2023، وبتستخدم نفس اللغة تقريبًا. اللي هتتعلمه هنا هيفيدك في الاتنين.
