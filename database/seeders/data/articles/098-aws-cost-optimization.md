---
slug: aws-cost-optimization
kind: article
tag: AWS
icon: cloud
title: فاتورة AWS عالية؟ 10 خطوات تنزّلها من غير ما تضر الأداء
seo_title: تقليل تكلفة AWS: 10 خطوات عملية
excerpt: تلاقي الفلوس رايحة فين، وتمسح اللي منسي، وتصغّر اللي أكبر من اللازم، وتعمل alert قبل المفاجأة.
published_at: 2025-09-14
---
معظم الفواتير العالية مش سببها الزيارات، سببها حاجات اتعملت واتنسيت، وسيرفرات أكبر من اللازم. الترتيب ده من الأسهل للأصعب.

## 1. اعرف الفلوس رايحة فين

Cost Explorer، ورتّب بالـ Service وبعدها بالـ Usage type. غالبًا تلات خدمات بياخدوا معظم الفاتورة. ابدأ بيهم وبس.

## 2. اعمل alert النهارده

AWS Budgets: تنبيه عند 80% من المتوقع، ومعاه Cost Anomaly Detection. ده ما بيوفرش، بس بيمنع إن غلطة تعيش شهر.

## 3. امسح المنسي

```bash
# disks not attached to anything
aws ec2 describe-volumes --filters Name=status,Values=available \
  --query 'Volumes[].[VolumeId,Size,CreateTime]' --output table

# elastic IPs not in use
aws ec2 describe-addresses \
  --query 'Addresses[?AssociationId==null].PublicIp'
```

ودوّر كمان على load balancers من غير targets، و snapshots قديمة، و NAT gateways في بيئات محدش بيستخدمها. وشوف كل الـ regions.

> خد snapshot للديسك قبل ما تمسحه. الـ snapshot أرخص، وبيحميك لو طلع مهم.

## 4. اقفل بيئات التطوير بالليل

سيرفر شغال 10 ساعات في 5 أيام بياخد 50 ساعة بدل 168، يعني توفير حوالي 70%. EventBridge Scheduler يقدر يوقّف ويشغّل EC2 و RDS.

## 5. صغّر اللي أكبر من اللازم

Compute Optimizer بيقترح مقاسات من الاستخدام الحقيقي. CPU متوسطه 5% معناها إنك بتدفع في الهوا. ولو شغال Kubernetes، المشكلة غالبًا في [requests](/blog/kubernetes-requests-limits) مبالغ فيها.

## 6. غيّر النوع

- الديسكات من `gp2` لـ `gp3`: أرخص، وبيتغير وهو شغال.
- معالجات Graviton (الأنواع اللي فيها `g`، زي `t4g` و `m7g`): أرخص غالبًا لنفس الأداء، بشرط إن الـ image تدعم arm64.

## 7. الترافيك

- **NAT Gateway:** بيتحاسب بالجيجا. اعمل Gateway Endpoint لـ S3 و DynamoDB، ومجاني.
- **بين الـ AZs:** خدمتين بيتكلموا كتير عبر AZs بيتحاسبوا على كل جيجا.
- **للإنترنت:** CloudFront قدام S3.

## 8. S3 واللوج

Lifecycle ينقل القديم لأنواع أرخص. التفاصيل في [شرح S3](/blog/aws-s3-guide). و CloudWatch Logs من غير retention بيفضل للأبد:

```bash
aws logs put-retention-policy --log-group-name /ecs/api --retention-in-days 30
```

## 9. Spot للشغل اللي يستحمل

الـ CI، ومعالجة الداتا، وworkers: خصم كبير، بس AWS ممكن تسحب السيرفر بإنذار دقيقتين. مش للداتابيز.

## 10. الالتزام، آخر خطوة

Savings Plans بتدي خصم مقابل التزام سنة أو تلاتة. **اعملها بعد التصغير مش قبله**، وإلا هتلتزم بحاجة إنت مش محتاجها. وابدأ بـ 60 لـ 70% من استهلاكك الثابت.

## خليها عادة

حط tags على كل حاجة: `Project` و `Env` و `Owner`. ومرة في الشهر، نص ساعة مع الفريق على الفاتورة. اللي محدش بيبص عليه بيزيد.
