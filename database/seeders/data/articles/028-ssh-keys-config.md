---
slug: ssh-keys-config
kind: lesson
tag: Linux
icon: terminal
title: شرح SSH keys وملف config: ادخل سيرفراتك من غير باسورد وبأمان
seo_title: شرح SSH keys وملف SSH config بالعربي
excerpt: اعمل مفتاح SSH، وانقله للسيرفر، واختصر أوامرك بملف config، واقفل الدخول بالباسورد من غير ما تقفل على نفسك.
published_at: 2025-07-30
---
الدخول بالباسورد معناه إن أي حد على الإنترنت يقدر يفضل يجرّب لحد ما يدخل. المفتاح بيحل ده: ملف خاص على جهازك، وملف عام على السيرفر، وعمرك ما بتبعت سر على الشبكة.

## اعمل المفتاح

```bash
ssh-keygen -t ed25519 -C "ali@laptop"
```

هيسألك عن passphrase. اكتبها، لأنها اللي بتحمي المفتاح لو اللابتوب اتسرق. وهيطلعلك ملفين:

- `id_ed25519`: الخاص. ما يخرجش من جهازك أبدًا.
- `id_ed25519.pub`: العام. ده اللي بتحطه على السيرفرات و GitHub.

## انقله للسيرفر

```bash
ssh-copy-id ali@10.0.1.20
```

لو الأمر مش موجود، ضيف محتوى الملف العام بنفسك في `~/.ssh/authorized_keys` على السيرفر، وظبط الصلاحيات:

```bash
chmod 700 ~/.ssh && chmod 600 ~/.ssh/authorized_keys
```

## اختصر بملف config

بدل ما تكتب الأمر الطويل كل مرة، اكتب في `~/.ssh/config`:

```text
Host web1
  HostName 10.0.1.20
  User ali
  IdentityFile ~/.ssh/id_ed25519

Host db1
  HostName 10.0.2.15
  User ali
  ProxyJump web1
```

دلوقتي `ssh web1` كفاية. و `ProxyJump` بيعدّيك على `web1` عشان توصل لسيرفر جوه شبكة خاصة، من غير ما تنقل مفتاحك لأي سيرفر في النص. ونفس الأسماء شغالة مع `scp` و `rsync` و `git`.

## اقفل الباسورد

اعمل الملف `/etc/ssh/sshd_config.d/10-hardening.conf`:

```text
PasswordAuthentication no
PermitRootLogin no
```

وبعدين:

```bash
sudo sshd -t && sudo systemctl reload ssh
```

> سيب الجلسة الحالية مفتوحة، وجرّب الدخول من terminal تاني. لو حاجة غلط، لسه معاك باب مفتوح.

اسم الـ service على Red Hat هو `sshd` مش `ssh`.

## Permission denied (publickey)

شغّل `ssh -v web1` واقرا:

1. **المفتاح مش بيتعرض:** حدد `IdentityFile` في الـ config.
2. **اتعرض واترفض:** المفتاح العام مش في `authorized_keys` بتاع الـ user ده، أو الـ user غلط. على AWS مثلًا Ubuntu اسمه `ubuntu` و Amazon Linux اسمه `ec2-user`.
3. **كله صح وبرضه مرفوض:** صلاحيات الـ home أو `.ssh` مفتوحة زيادة. السبب هتلاقيه على السيرفر في `sudo journalctl -u ssh`.

## Host key verification failed

معناها إن السيرفر اللي بترد عليه مش هو اللي تعرفه. لو إنت عارف إنه اتعمل من جديد، امسح القديم بـ `ssh-keygen -R 10.0.1.20`. لو مش عارف السبب، ما تكمّلش واسأل الأول.

للاتصال بسيرفر على AWS، شوف [حل مشكلة SSH timeout مع EC2](/blog/aws-ec2-ssh-timeout).
