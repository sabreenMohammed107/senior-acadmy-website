---
slug: terraform-vs-ansible
kind: article
tag: Terraform
icon: layers
title: الفرق بين Terraform و Ansible: مش بديلين، وده ليه
seo_title: الفرق بين Terraform و Ansible
excerpt: واحد بيعمل السيرفر والتاني بيظبطه. مقارنة بأمثلة، وإزاي تستخدمهم مع بعض، وتتعلم أنهي الأول.
published_at: 2025-07-25
---
سؤال إنترفيو متكرر. الإجابة القصيرة: **Terraform بيبني البيت، و Ansible بيفرشه.**

## الفرق

| | Terraform | Ansible |
|---|---|---|
| شغله الأساسي | يعمل موارد: شبكات، سيرفرات، داتابيز | يظبط السيرفرات: برامج، ملفات، users |
| الأسلوب | توصف النتيجة | خطوات بالترتيب، وكل خطوة بتوصف نتيجة |
| اللغة | HCL | YAML |
| بيفتكر اللي عمله | أيوه، ملف state | لأ، بيفحص كل مرة |
| يعرف يمسح اللي شلته من الكود | أيوه | لأ، لازم تكتب `state: absent` |
| بيتصل إزاي | APIs | SSH |

السطر قبل الأخير أهم فرق عملي. لو مسحت resource من ملف Terraform، هيمسحه من AWS. لو مسحت task من Ansible، اللي اتعمل هيفضل موجود.

## نفس الهدف بالاتنين

Terraform بيعمل السيرفر:

```hcl
resource "aws_instance" "web" {
  ami           = data.aws_ami.ubuntu.id
  instance_type = "t3.small"
  tags          = { Role = "web" }
}
```

و Ansible بيسطّب عليه:

```yaml
- hosts: role_web
  become: true
  tasks:
    - name: Install nginx
      ansible.builtin.apt:
        name: nginx
        state: present
        update_cache: true
```

## هو ينفع واحد يعمل شغل التاني؟

ينفع، بس بصعوبة:

- Ansible عنده modules لـ AWS، بس من غير state مش هيعرف يقولك "ده اللي هيتغير" بدقة، ولا ينضف وراه.
- Terraform عنده `provisioner` يشغّل أوامر على السيرفر، وتوثيقه الرسمي نفسه بيقول استخدمه كآخر حل.

## إزاي يشتغلوا مع بعض؟

اربطهم بالـ tags بدل ما تنقل IPs بإيدك. ملف `aws_ec2.yml`:

```yaml
plugin: amazon.aws.aws_ec2
regions: [eu-west-1]
keyed_groups:
  - key: tags.Role
    prefix: role
```

كده أي سيرفر Terraform يعمله بـ `Role=web` يدخل لوحده في مجموعة `role_web`.

## إمتى مش محتاج Ansible؟

- تطبيقاتك كلها containers على EKS أو ECS.
- بتبني AMI جاهزة بـ Packer، ولما تحتاج تغيير بتستبدل السيرفر بدل ما تعدّله.
- إعداد بسيط وقت التشغيل الأول يكفيه `user_data`.

## إمتى لسه محتاجه؟

- سيرفرات موجودة من سنين ومش هتتبني من جديد.
- سيرفرات عندك في الشركة مش على كلاود.
- أجهزة شبكة.
- مهام على كذا سيرفر: تحديثات، وتغيير مفاتيح.

## أتعلم أنهي الأول؟

لو هدفك كلاود: [Terraform](/blog/terraform-tutorial)، هتلاقيه في معظم الوظايف. لو شغلك الحالي إدارة سيرفرات: [Ansible](/blog/ansible-tutorial)، هينفعك من بكرة. والاتنين أسهل لو Linux عندك قوي.
