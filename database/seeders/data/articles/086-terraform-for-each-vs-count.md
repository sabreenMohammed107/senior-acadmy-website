---
slug: terraform-for-each-vs-count
kind: article
tag: Terraform
icon: layers
title: الفرق بين count و for_each في Terraform والغلطة اللي بتمسح سيرفراتك
seo_title: الفرق بين count و for_each في Terraform
excerpt: ليه مسح عنصر من النص مع count بيعيد إنشاء اللي بعده، وإزاي تحوّل لـ for_each من غير ما تمسح حاجة.
published_at: 2026-05-31
---
الاتنين بيعملوا كذا نسخة من نفس الـ resource. الفرق في إزاي Terraform بيفتكر كل نسخة، والفرق ده ممكن يوقّع production.

## count: بالرقم

```hcl
variable "users" {
  default = ["ali", "mona", "sara"]
}

resource "aws_iam_user" "team" {
  count = length(var.users)
  name  = var.users[count.index]
}
```

في الـ state:

```text
aws_iam_user.team[0]  ali
aws_iam_user.team[1]  mona
aws_iam_user.team[2]  sara
```

دلوقتي امسح `mona` من القايمة. `sara` بقت رقم 1 بدل 2. Terraform هيشوف إن رقم 1 اتغير اسمه، ورقم 2 اختفى. يعني هيلمس `sara` مع إنك ما قربتش منها. ولو كان ده ديسك أو داتابيز، كان هيتمسح ويتعمل من جديد.

## for_each: بالاسم

```hcl
resource "aws_iam_user" "team" {
  for_each = toset(var.users)
  name     = each.key
}
```

```text
aws_iam_user.team["ali"]
aws_iam_user.team["mona"]
aws_iam_user.team["sara"]
```

مسحت `mona`؟ هي بس اللي تتمسح. الترتيب مالوش أي تأثير.

## مع map لما كل واحد ليه إعداداته

```hcl
variable "services" {
  default = {
    api    = { port = 8000, cpu = 512 }
    worker = { port = 9000, cpu = 256 }
  }
}

resource "aws_security_group" "svc" {
  for_each = var.services
  name     = "svc-${each.key}"
  vpc_id   = var.vpc_id

  ingress {
    from_port   = each.value.port
    to_port     = each.value.port
    protocol    = "tcp"
    cidr_blocks = ["10.0.0.0/16"]
  }
}
```

## إمتى count مناسب؟

حالة واحدة تقريبًا: أعمل الحاجة ولا لأ:

```hcl
resource "aws_eip" "nat" {
  count  = var.enable_nat ? 1 : 0
  domain = "vpc"
}
```

وتستخدمه بـ `one(aws_eip.nat[*].public_ip)`.

## حوّل من count لـ for_each بأمان

لو غيّرت الكود بس، الـ plan هيمسح الكل ويعمله. قوله مين بقى مين:

```hcl
moved {
  from = aws_iam_user.team[0]
  to   = aws_iam_user.team["ali"]
}

moved {
  from = aws_iam_user.team[1]
  to   = aws_iam_user.team["mona"]
}
```

شغّل `terraform plan`، ولازم يطلع `0 to destroy`.

## أخطاء هتقابلك

- **The "for_each" value depends on resource attributes that cannot be determined until apply:** بتستخدم قيمة لسه مش معروفة، زي ID لحاجة هتتعمل. خلي الـ key اسم ثابت إنت كاتبه، والـ ID في القيمة.
- **for_each argument must be a map, or set of strings:** إديته list. لفها بـ `toset()`.
- **Sensitive values cannot be used as for_each arguments:** الـ key بيظهر في الـ state والـ plan، فما ينفعش يبقى سر.

القاعدة: `for_each` دايمًا، إلا لو السؤال "آه ولا لأ".
