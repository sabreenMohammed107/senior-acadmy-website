---
slug: aws-iam-roles-policies
kind: article
tag: AWS
icon: cloud
title: شرح AWS IAM: الفرق بين user و role و policy وإزاي تكتب صلاحية صح
seo_title: شرح AWS IAM roles و policies بالعربي
excerpt: ليه تبطل access keys، وإزاي تقرا policy سطر سطر، وتفسر AccessDenied، وتدي أقل صلاحية ممكنة.
published_at: 2025-10-13
---
كل طلب بيوصل لـ AWS بيتسأل سؤالين: إنت مين؟ ومسموحلك بإيه؟ IAM هو اللي بيجاوب.

## التلات كلمات

- **User:** هوية دايمة لشخص، معاها باسورد أو access key.
- **Role:** هوية مؤقتة أي حد مسموحله يلبسها، ومفاتيحها بتنتهي لوحدها.
- **Policy:** ورقة الصلاحيات اللي بتتعلق على user أو role.

## القاعدة: استخدم roles

| مين محتاج يدخل | استخدم |
|---|---|
| تطبيق على EC2 | Instance profile (role) |
| Lambda أو ECS task | execution role و task role |
| pod على EKS | EKS Pod Identity أو IRSA |
| GitHub Actions | role بـ [OIDC](/blog/github-actions-oidc) |
| موظفين | IAM Identity Center |

الـ access key الدايم هو أكتر حاجة بتتسرب. لو عندك واحد على سيرفر، استبدله بـ role والكود مش هيتغير، لأن الـ SDK بيلاقيها لوحده.

## اقرا policy

```json
{
  "Version": "2012-10-17",
  "Statement": [
    {
      "Effect": "Allow",
      "Action": ["s3:GetObject", "s3:PutObject"],
      "Resource": "arn:aws:s3:::shop-uploads/*"
    },
    {
      "Effect": "Allow",
      "Action": "s3:ListBucket",
      "Resource": "arn:aws:s3:::shop-uploads"
    }
  ]
}
```

لاحظ الفرق: الملفات محتاجة `/*` في الآخر، وعرض القايمة على الـ bucket نفسه. نسيان ده أشهر سبب لـ AccessDenied مع S3.

## القرار بيتاخد إزاي؟

1. فيه `Deny` صريح في أي مكان؟ ممنوع، وخلاص.
2. فيه `Allow`؟ مسموح.
3. مفيش حاجة؟ ممنوع.

## الـ role ليها ورقتين

- **Permissions policy:** تقدر تعمل إيه.
- **Trust policy:** مين يقدر يلبسها.

```json
{
  "Effect": "Allow",
  "Principal": { "Service": "ec2.amazonaws.com" },
  "Action": "sts:AssumeRole"
}
```

لو الخطأ `not authorized to perform: sts:AssumeRole`، دي يا الـ trust policy يا صلاحية اللي بيطلب.

## فسّر AccessDenied

```bash
aws sts get-caller-identity
```

أول سؤال دايمًا: أنا مين؟ كتير بتلاقي نفسك داخل بحساب تاني خالص. بعدها اقرا الرسالة: فيها الـ action والـ resource بالظبط. ولو لسه مش واضح، IAM Policy Simulator بيجربلك.

## أقل صلاحية، عمليًا

1. ابدأ بـ policy ضيقة، وزوّد اللي يطلعلك فيه خطأ.
2. بعد شهر، بص على **Last accessed** وشيل اللي ما اتستخدمش.
3. IAM Access Analyzer يقدر يكتب policy من الاستخدام الفعلي في CloudTrail.

`"Action": "*"` مع `"Resource": "*"` معناها admin. ما تسيبهاش "مؤقتًا"، لأن المؤقت بيعيش.

## أول ساعة في أي حساب جديد

- MFA على root، وما تستخدموش تاني.
- مفيش access keys لـ root.
- CloudTrail شغال.
- budget alert، وتفاصيله في [تقليل فاتورة AWS](/blog/aws-cost-optimization).
