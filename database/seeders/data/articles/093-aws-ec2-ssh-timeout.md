---
slug: aws-ec2-ssh-timeout
kind: lesson
tag: AWS
icon: cloud
title: حل مشكلة SSH مع EC2: Connection timed out و Permission denied
seo_title: حل مشكلة SSH timeout مع AWS EC2
excerpt: الفرق بين الرسالتين بيوفر نص الوقت. خطوات بالترتيب من Security Group لحد المفتاح، وبديل SSM من غير بورت 22.
published_at: 2026-09-05
---
عملت EC2 ومش عارف تدخلها؟ اقرا الرسالة الأول، لأن كل واحدة في مكان مختلف تمامًا:

| الرسالة | المشكلة في |
|---|---|
| `Connection timed out` | الشبكة: الطلب ما وصلش |
| `Connection refused` | وصل، بس SSH مش شغال |
| `Permission denied (publickey)` | وصل وشغال، والمفتاح أو الـ user غلط |

## Connection timed out

امشي بالترتيب:

1. **Security Group:** فيه inbound على بورت 22 من الـ IP بتاعك؟ الـ IP البيتي بيتغير، فممكن كان شغال امبارح:

```bash
curl -s https://checkip.amazonaws.com
```

2. **Public IP:** الـ instance ليها واحد؟ لو عملت stop و start، الـ IP اتغير، إلا لو عندك Elastic IP.
3. **Subnet عامة؟** الـ route table فيها `0.0.0.0/0` على Internet Gateway. لو private، مش هتوصلها مباشرة أصلًا. راجع [شرح VPC](/blog/aws-vpc-explained).
4. **NACL:** لو حد غيّرها، لازم تسمح بالدخول على 22 وبالخروج على 1024 لـ 65535.
5. **شبكتك إنت:** فيه شركات وأماكن بتمنع بورت 22. جرّب من موبايلك.

## Connection refused

- الـ instance لسه بتقوم. استنى الـ status checks تبقى 2/2.
- SSH واقف أو على بورت تاني. شوف **Get system log** من الـ console.

## Permission denied (publickey)

**الـ user غلط؟** كل نظام ليه اسم:

| النظام | الـ user |
|---|---|
| Amazon Linux | `ec2-user` |
| Ubuntu | `ubuntu` |
| Debian | `admin` |
| RHEL | `ec2-user` |

**المفتاح غلط؟** لازم نفس الـ key pair اللي اخترته وقت الإنشاء:

```bash
chmod 400 shop.pem
ssh -i shop.pem -v ubuntu@54.10.20.30
```

لو شفت `UNPROTECTED PRIVATE KEY FILE` يبقى ناقصك الـ `chmod`.

## ضيّعت المفتاح؟

AWS مش بتحتفظ بنسخة. بس تقدر تدخل بـ SSM لو متظبط، أو بـ EC2 Instance Connect، وتضيف مفتاح جديد في `authorized_keys`. لو ولا واحد متاح: وقّف الـ instance، وركّب الديسك بتاعها على instance تانية، وعدّل الملف، ورجّعه.

## الأحسن: من غير بورت 22 خالص

SSM Session Manager بيدخلك من غير SSH ولا مفتاح ولا public IP:

1. اربط الـ instance بـ role فيها `AmazonSSMManagedInstanceCore`.
2. الـ SSM agent موجود جاهز على Amazon Linux و Ubuntu.
3. سطّب Session Manager plugin على جهازك.

```bash
aws ssm start-session --target i-0abc123
```

وتقفل 22 من الـ Security Group نهائي. وكل جلسة بتتسجل باسم اللي فتحها، وده مستحيل تعمله بمفتاح مشترك بين الفريق.

> أيًا كان الحل، ما تفتحش 22 على `0.0.0.0/0`. هتلاقي محاولات تخمين في دقايق.

وعشان ترتب دخولك على كذا سيرفر، استخدم [ملف SSH config](/blog/ssh-keys-config).
