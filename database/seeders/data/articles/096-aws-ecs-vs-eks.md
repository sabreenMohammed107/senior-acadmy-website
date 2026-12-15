---
slug: aws-ecs-vs-eks
kind: article
tag: AWS
icon: cloud
title: الفرق بين ECS و EKS و Fargate: تشغّل الـ containers فين على AWS؟
seo_title: الفرق بين ECS و EKS و Fargate
excerpt: مقارنة صريحة للتعقيد والتكلفة والمهارات المطلوبة، وجدول يساعدك تختار على حسب حجم فريقك.
published_at: 2025-09-19
---
عندك Docker image جاهزة وعايز تشغلها على AWS. هتلاقي تلات أسماء، ومعظم اللخبطة سببها إن واحد فيهم مش من نفس النوع.

## رتّبهم صح

- **ECS و EKS:** مين **بيدير** الـ containers. الأول بتاع AWS، والتاني Kubernetes.
- **Fargate و EC2:** الـ containers بتشتغل **على إيه**. الأول من غير سيرفرات، والتاني سيرفراتك.

يعني ممكن ECS على Fargate، أو ECS على EC2، أو EKS على أي واحد فيهم.

## ECS ولا EKS؟

| | ECS | EKS |
|---|---|---|
| وقت البداية | يوم | أسابيع للإعداد الصح |
| تمن الإدارة | مفيش | رسوم ثابتة لكل cluster |
| الترقية | AWS بتتصرف | إنت، كذا مرة في السنة |
| أدوات حواليه | أدوات AWS | عالم Kubernetes كله |
| ينفع بره AWS | تقريبًا لأ | أيوه |
| التوظيف | أقل شيوعًا | مطلوب جدًا |

## Fargate ولا EC2؟

**Fargate:** مفيش سيرفر تحدّثه، وبتدفع على الـ CPU والذاكرة اللي طلبتهم. مناسب للأحمال الصغيرة والمتقطعة.

**EC2:** أرخص لو سيرفراتك مليانة طول الوقت، وضروري لو محتاج GPU أو DaemonSets أو نوع معين.

## شكل ECS task

```json
{
  "family": "api",
  "requiresCompatibilities": ["FARGATE"],
  "networkMode": "awsvpc",
  "cpu": "512",
  "memory": "1024",
  "executionRoleArn": "arn:aws:iam::123456789012:role/ecsExecution",
  "taskRoleArn": "arn:aws:iam::123456789012:role/api",
  "containerDefinitions": [{
    "name": "api",
    "image": "123456789012.dkr.ecr.eu-west-1.amazonaws.com/api:1.4.0",
    "portMappings": [{ "containerPort": 8000 }],
    "logConfiguration": {
      "logDriver": "awslogs",
      "options": {
        "awslogs-group": "/ecs/api",
        "awslogs-region": "eu-west-1",
        "awslogs-stream-prefix": "api"
      }
    }
  }]
}
```

فيه role اتنين وبيتلخبطوا: الـ **execution role** لـ ECS نفسه عشان يسحب الـ image ويكتب اللوج، والـ **task role** لتطبيقك عشان يكلم S3 وغيره.

وللتشخيص، شوف سبب الوقوف:

```bash
aws ecs describe-tasks --cluster prod --tasks <id> --query 'tasks[].stoppedReason'
```

## اختار

- **3 خدمات وفريق صغير على AWS بس:** ECS على Fargate. هتنزّل production في أيام.
- **عشرات الخدمات، وعندك حد فاهم Kubernetes، أو محتاج Helm و operators و GitOps:** EKS.
- **كود بيشتغل لما حدث يحصل:** [Lambda](/blog/aws-lambda-tutorial).
- **تطبيق واحد صغير:** EC2 عليها Docker Compose كفاية. مفيش جايزة للتعقيد.

غلطة شائعة: فريق من شخصين بيختار EKS عشان الـ CV، وبعدين نص وقته في ترقيات الـ cluster.

ولو هدفك الوظيفة، اتعلم Kubernetes في كل الأحوال، لأن معرفته بتنقلك لأي كلاود. ابدأ من [درس Kubernetes](/blog/kubernetes-tutorial).
