---
slug: aws-for-devops
kind: article
tag: AWS
icon: cloud
title: أهم خدمات AWS لمهندس DevOps: تبدأ بإيه من بين كل الخدمات دي
seo_title: أهم خدمات AWS لمهندس DevOps بالعربي
excerpt: خدمات AWS اللي هتقابلك فعلًا في شغل DevOps: IAM و VPC و EC2 و S3 و RDS و ECS و EKS و CloudWatch، مع بنية مرجعية وضبط التكلفة.
published_at: 2026-12-13
---
AWS فيها أكتر من 200 خدمة، ومحدش بيستخدمهم كلهم. شغل DevOps اليومي بيدور حوالين حوالي عشر خدمات. لو فهمتهم كويس، الباقي هتقرا عنه وقت ما تحتاجه.

## بنية تطبيق ويب على AWS

![بنية تطبيق ويب على AWS من Route 53 إلى ALB ثم التطبيق و RDS](/assets/blog/diagrams/aws-for-devops.webp)

المستخدم بيوصل لـ Route 53، ومنه لـ load balancer في public subnets. التطبيق والداتابيز في private subnets، وموزعين على منطقتين (Availability Zones). لو منطقة وقعت، التانية شغالة.

## الخدمات بالترتيب اللي تتعلمها بيه

### 1. IAM: مين يعمل إيه

الأساس اللي كل حاجة بتتبني عليه. اتعلم الفرق بين User و Role و Policy. القاعدة: أقل صلاحية تكفي، و roles مؤقتة بدل مفاتيح دايمة. وفعّل MFA على الـ root account وما تستخدمهوش في الشغل اليومي.

### 2. VPC: شبكتك الخاصة

- **Public subnet** ليها طريق للإنترنت عن طريق Internet Gateway.
- **Private subnet** مفيش حد يوصلها من بره مباشرة.
- **Security Group** هو firewall على مستوى المورد.
- **NAT Gateway** بيخلي الـ private تطلع للإنترنت، وليه تكلفة بالساعة وبالبيانات.

لو المفاهيم دي جديدة، ارجع لـ [أساسيات الشبكات](/blog/networking-for-devops).

### 3. EC2: السيرفرات

اتعلم الـ AMI والـ instance types و Auto Scaling Group. وللدخول على السيرفر استخدم Session Manager بدل ما تفتح port 22 للعالم.

### 4. S3: تخزين الملفات

للـ backups واللوجز والملفات الثابتة و [Terraform state](/blog/terraform-state). سيب Block Public Access شغال، وفعّل versioning على اللي ما يتعوضش.

### 5. RDS: الداتابيز

PostgreSQL أو MySQL من غير ما تدير السيرفر، ومنها Aurora وهي نسخة AWS المعمولة للأحمال الكبيرة. فعّل Multi-AZ في production، وجرّب ترجع backup مرة على الأقل.

### 6. ECS و EKS و Lambda: تشغيل الكود

| الخدمة | اختارها لما |
|---|---|
| Lambda | مهام قصيرة بتشتغل عند حدث معين |
| ECS مع Fargate | containers من غير إدارة سيرفرات |
| EKS | محتاج [Kubernetes](/blog/kubernetes-tutorial) وعندك فريق يديره |
| EC2 | محتاج تحكم كامل في نظام التشغيل |

### 7. CloudWatch و CloudTrail: تشوف اللي بيحصل

CloudWatch للأرقام واللوجز والتنبيهات. CloudTrail بيسجل مين عمل إيه في الحساب، ودي أول حاجة تفتحها لو مورد اختفى.

## مقارنة سريعة: AWS و Azure و Google Cloud

| | AWS | Azure | Google Cloud |
|---|---|---|---|
| سيرفرات | EC2 | Virtual Machines | Compute Engine |
| ملفات | S3 | Blob Storage | Cloud Storage |
| Kubernetes | EKS | AKS | GKE |
| Functions | Lambda | Functions | Cloud Run functions |

اتعلم واحدة بعمق. المفاهيم بتتنقل معاك، والأسماء بس اللي بتتغير.

## ازاي ما تتفاجئش بالفاتورة

1. اعمل Budget بتنبيه قبل ما تنشئ أي حاجة.
2. امسح الـ labs بعد ما تخلص. الـ NAT Gateway والـ load balancer بيتحسبوا حتى لو محدش بيستخدمهم.
3. حط tags على كل مورد: المشروع والبيئة وصاحبه.
4. راجع Cost Explorer كل أسبوع.

```bash
aws sts get-caller-identity       # which account am I in
aws ec2 describe-instances \
  --query 'Reservations[].Instances[].[InstanceId,State.Name,InstanceType]' \
  --output table
```

الأمر الأول عادة كويسة قبل أي أمر بيغيّر حاجة.

## اعملها بالكود من البداية

جرّب الخدمة من الـ console مرة عشان تفهمها، وبعدها ابنيها بـ [Terraform](/blog/terraform-tutorial). كده تقدر تمسحها وترجعها في دقايق، وده كمان بيوفر فلوس.

## أسئلة شائعة

### أبدأ بأنهي شهادة AWS؟

لو جديد خالص، Cloud Practitioner بتدي صورة عامة. لو عندك أساس تقني، ادخل على Solutions Architect Associate على طول.

### AWS مطلوبة أكتر ولا Azure؟

بتختلف حسب السوق والشركة. شركات كتير شغالة بمنتجات Microsoft بتميل لـ Azure. شوف إعلانات الوظايف في البلد اللي مستهدفها وقرر.

### عايز أتخصص في AWS، أعمل إيه؟

بعد ما تثبّت الأساس، كمّل في مسار متخصص زي [دبلومة AWS Cloud Engineer](/courses/aws-pro).
