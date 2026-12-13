---
slug: ufw-firewall
kind: lesson
tag: Linux
icon: terminal
title: شرح UFW: اقفل سيرفر Linux من غير ما تقفل على نفسك
seo_title: شرح جدار الحماية UFW في Ubuntu
excerpt: الأوامر بالترتيب الآمن، وإزاي تسمح لـ IP معين بس، وليه Docker بيتخطى UFW من غير ما تاخد بالك.
published_at: 2025-05-24
---
السيرفر الجديد بيبدأ ياخد محاولات دخول بعد دقايق من تشغيله. القاعدة بسيطة: اقفل كل حاجة، وافتح اللي محتاجه بس. و `ufw` هو أسهل طريقة على Ubuntu.

## الترتيب الآمن

```bash
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow OpenSSH
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
sudo ufw status verbose
```

> سطر `OpenSSH` لازم قبل `enable`. لو نسيته هتقفل على نفسك، ولو SSH على بورت تاني، افتح البورت ده بالرقم.

## اسمح لمكان معين بس

الداتابيز مالهاش دعوة بالإنترنت. اسمح لسيرفر التطبيق بس:

```bash
sudo ufw allow from 10.0.1.0/24 to any port 5432 proto tcp
sudo ufw allow from 203.0.113.7 to any port 22 proto tcp
```

والأمر ده بيقلل محاولات التخمين على SSH، لأنه بيوقف أي IP بيحاول كتير في وقت قصير:

```bash
sudo ufw limit OpenSSH
```

## امسح قاعدة

```bash
sudo ufw status numbered
sudo ufw delete 3
```

الأرقام بتتغير بعد كل مسح، فاعرضها تاني قبل ما تمسح اللي بعدها.

## المفاجأة: Docker بيتخطى UFW

لو شغلت container بالشكل ده:

```bash
docker run -p 5432:5432 postgres
```

البورت هيبقى مفتوح للإنترنت حتى لو UFW قافله. السبب إن Docker بيكتب قواعده في iptables بنفسه، والترافيك بيعدي عليها قبل قواعد UFW. الحل:

```bash
docker run -p 127.0.0.1:5432:5432 postgres
```

كده البورت متاح من السيرفر نفسه بس. والأحسن من كده ما تعملش `-p` خالص للداتابيز، وخلي التطبيق يوصلها من [شبكة Docker](/blog/docker-networking).

## اتأكد من بره

```bash
ss -tlnp                 # on the server: what listens
nmap -Pn 203.0.113.50    # from another machine
```

`ss` بيقولك مين سامع، و `nmap` من جهاز تاني بيقولك مين مفتوح فعلًا. اعمل ده على سيرفراتك بس.

## على الكلاود محتاجه؟

الـ Security Groups في AWS بتعمل نفس الشغل من بره السيرفر، وهي خط الدفاع الأول. UFW طبقة تانية كويسة، بس لو الاتنين شغالين افتكر إن أي بورت محتاج يتفتح في المكانين. الفرق بينهم وبين NACL في [المقال ده](/blog/security-group-vs-nacl).
