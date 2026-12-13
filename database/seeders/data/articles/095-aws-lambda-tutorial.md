---
slug: aws-lambda-tutorial
kind: lesson
tag: AWS
icon: cloud
title: درس AWS Lambda: شغّل كود من غير سيرفر وإمتى ده فكرة وحشة
seo_title: شرح AWS Lambda بالعربي للمبتدئين
excerpt: أول function بـ Python مع S3 trigger، والـ cold start، والحدود، والحالات اللي Lambda فيها أغلى من سيرفر.
published_at: 2025-10-29
---
كل ما صورة تترفع، عايز تعمل منها نسخة صغيرة. تشغّل سيرفر 24 ساعة عشان 50 صورة في اليوم؟ Lambda بتشغّل الكود لما الحدث يحصل بس، وبتدفع على وقت التشغيل.

## أول function

`handler.py`:

```python
import os
import urllib.parse
import boto3

s3 = boto3.client("s3")          # outside: reused between calls

def handler(event, context):
    for record in event["Records"]:
        bucket = record["s3"]["bucket"]["name"]
        key = urllib.parse.unquote_plus(record["s3"]["object"]["key"])
        head = s3.head_object(Bucket=bucket, Key=key)
        print({"key": key, "size": head["ContentLength"]})
        s3.copy_object(
            Bucket=os.environ["OUT_BUCKET"],
            Key=f"processed/{key}",
            CopySource={"Bucket": bucket, "Key": key},
        )
    return {"ok": True}
```

لاحظ حاجتين:

- الـ client بره الـ handler، فبيتعمل مرة وبيتستخدم تاني.
- الناتج في bucket **تاني**. لو كتبته في نفس الـ bucket اللي بيشغّل الـ function، هتشغّل نفسها للأبد، والفاتورة هتفاجئك.

## الإعدادات المهمة

| الإعداد | الافتراضي | نصيحة |
|---|---|---|
| Timeout | 3 ثواني | ظبطه حسب الشغل، والحد 15 دقيقة |
| Memory | 128MB | زوّدها، لأن الـ CPU بيزيد معاها |
| Concurrency | حد للحساب كله | حط حد للـ function اللي بتكلم داتابيز |

زيادة الذاكرة ممكن تطلع أرخص، لأن الوقت بيقل أكتر. جرّب كذا رقم وقيس.

## بيشتغل بإيه؟

S3، أو API Gateway، أو SQS، أو جدول زمني بـ EventBridge، أو Function URL مباشر. وللشغل المهم حط SQS في النص ومعاها dead-letter queue، عشان الحدث اللي يفشل ما يضيعش.

## الـ cold start

أول طلب بعد فترة هدوء بياخد وقت زيادة لحد ما البيئة تتجهز. عشان تقلله:

- باكدج أصغر ومكتبات أقل.
- ما تحطش الـ function في VPC إلا لو محتاجة حاجة جواها.
- لو لازم رد سريع دايمًا، Provisioned Concurrency، بس بتدفع فيها طول الوقت.

## أخطاء شائعة

- **Task timed out:** الوقت قليل، أو الـ function في VPC ومفيش NAT فمش واصلة للإنترنت.
- **AccessDenied:** الـ execution role ناقصة صلاحية. شوف [شرح IAM](/blog/aws-iam-roles-policies).
- **Unable to import module:** المكتبة مش في الباكدج، أو مبنية على Mac. ابنيها جوه Docker على Linux.
- **too many connections في الداتابيز:** كل نسخة بتفتح اتصال. استخدم RDS Proxy.

## إمتى ما تستخدمهاش؟

- ترافيك ثابت وعالي طول اليوم. container شغال هيبقى أرخص غالبًا.
- شغل أطول من 15 دقيقة.
- اتصالات بتفضل مفتوحة زي WebSocket مباشر.

وقتها شوف [ECS أو EKS](/blog/aws-ecs-vs-eks). أما الشغل المتقطع اللي بيبدأ بحدث، فهو مكان Lambda الطبيعي.
