---
slug: security-group-vs-nacl
kind: article
tag: AWS
icon: cloud
title: الفرق بين Security Group و NACL في AWS بمثال عملي
seo_title: الفرق بين Security Group و NACL
excerpt: stateful و stateless يعني إيه في الواقع، وليه NACL بتكسر الاتصال من غير سبب واضح، وإزاي ترتب قواعدك.
published_at: 2025-09-23
---
الاتنين بيفلتروا الترافيك، والاتنين بيظهروا في أسئلة الإنترفيو والشهادات. الفرق بسيط لو فهمت كلمة واحدة: **stateful**.

## المقارنة

| | Security Group | NACL |
|---|---|---|
| بتتحط على | السيرفر نفسه | الـ subnet كلها |
| بتفتكر الاتصال | أيوه (stateful) | لأ (stateless) |
| أنواع القواعد | سماح بس | سماح ومنع |
| ترتيب القواعد | مش فارق | من أصغر رقم، وأول تطابق بيكسب |
| الافتراضي | يمنع الدخول ويسمح بالخروج | الـ default بتسمح بكل حاجة |

## يعني إيه stateful؟

سمحت بدخول 443 في الـ Security Group. الرد بيخرج لوحده، من غير قاعدة خروج، لأنها فاكرة إن فيه اتصال مفتوح.

في الـ NACL، الرد بيتعامل كأنه طلب جديد. لو سمحت بدخول 443 ونسيت الخروج، الاتصال هيفشل. والرد مش بيخرج على 443، لكن على بورت عشوائي عند العميل، فلازم تسمح بالمدى ده كله:

| الاتجاه | البورت | |
|---|---|---|
| دخول | 443 | الطلب |
| خروج | 1024 لـ 65535 | الرد |

ده سبب معظم المشاكل الغريبة بعد تعديل NACL.

## اربط الـ Security Groups ببعض

ما تكتبش IPs. اكتب اسم المجموعة اللي قبلها:

```hcl
resource "aws_vpc_security_group_ingress_rule" "db_from_api" {
  security_group_id            = aws_security_group.db.id
  referenced_security_group_id = aws_security_group.api.id
  from_port                    = 5432
  to_port                      = 5432
  ip_protocol                  = "tcp"
}
```

دلوقتي أي سيرفر جديد ياخد مجموعة `api` يوصل للداتابيز لوحده، وأي حاجة تانية لأ. حتى لو اتعمل لها نفس الـ IP.

## إمتى تستخدم NACL أصلًا؟

معظم الوقت سيبها على الافتراضي. استخدمها لما:

- عايز **تمنع** IP أو مدى معين بيهاجمك. الـ Security Group مفيهاش منع.
- عندك قاعدة أمان لازم تتطبق على subnet كاملة، مهما حد غلط في Security Group.

## الاتصال مش شغال، مين السبب؟

1. Security Group بتاعة **المستقبِل**: فيها دخول؟
2. Security Group بتاعة **المرسِل**: حد ضيّق الخروج؟
3. NACL للـ subnetين، دخول وخروج، يعني أربع قوايم.
4. الـ route tables.

ولو مش لاقيه، فعّل **VPC Flow Logs**: بتقولك `ACCEPT` ولا `REJECT` لكل اتصال. ولو لقيت الطلب `ACCEPT` والرد `REJECT`، دي NACL أكيد، لأن الـ Security Group ما بتعملش كده.

عشان تفهم الـ subnets نفسها، ارجع لـ [شرح VPC](/blog/aws-vpc-explained).
