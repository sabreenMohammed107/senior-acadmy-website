---
slug: ansible-tutorial
kind: lesson
tag: Ansible
icon: layers
title: شرح Ansible بالعربي: ظبّط 50 سيرفر بـ playbook واحد
seo_title: شرح Ansible بالعربي للمبتدئين مع playbook
excerpt: درس Ansible عملي: الـ inventory والـ modules والـ playbook والـ handlers والـ roles و Vault، مع مثال كامل لتجهيز سيرفرات Nginx.
published_at: 2026-12-13
---
عندك سيرفر واحد؟ ادخل بـ SSH وظبّطه. عندك 50؟ هتنسى واحد، وهتكتب أمر غلط في التاني. Ansible بيخليك توصف الشكل المطلوب مرة، وينفذه على الكل بنفس الطريقة.

## ليه Ansible سهل في البداية؟

- **Agentless:** مش بتسطّب حاجة على السيرفرات. محتاج SSH و Python بس.
- **YAML:** الـ playbook بيتقرا زي قايمة مهام.
- **Idempotent:** شغّله عشر مرات، وهيغيّر بس اللي محتاج يتغير.

## المكونات

![Ansible control node بيوصل للسيرفرات عن طريق SSH وينفذ playbook](/assets/blog/diagrams/ansible-tutorial.webp)

- **Control node:** جهازك أو سيرفر الأتمتة (Linux أو WSL).
- **Inventory:** قايمة السيرفرات مقسمة لمجموعات.
- **Module:** وحدة بتعمل حاجة واحدة، زي `dnf` أو `copy` أو `service`.
- **Playbook:** المهام بالترتيب.
- **Role:** playbook متقسم لملفات عشان تعيد استخدامه.

## الـ inventory وأول أمر

ملف `inventory.ini`:

```ini
[web]
web1 ansible_host=10.0.1.10
web2 ansible_host=10.0.1.11

[db]
db1 ansible_host=10.0.2.10

[all:vars]
ansible_user=devops
```

```bash
pipx install --include-deps ansible
ansible -i inventory.ini all -m ping
ansible -i inventory.ini web -a "uptime"
```

لو رجعلك `pong` من كل سيرفر، الاتصال تمام. لو لأ، المشكلة في SSH مش في Ansible.

## playbook كامل: تجهيز Nginx

ملف `web.yml`:

```yaml
- name: Configure web servers
  hosts: web
  become: true
  vars:
    http_port: 80

  tasks:
    - name: Install nginx
      ansible.builtin.package:
        name: nginx
        state: present

    - name: Deploy site config
      ansible.builtin.template:
        src: site.conf.j2
        dest: /etc/nginx/conf.d/site.conf
        owner: root
        group: root
        mode: "0644"
      notify: Reload nginx

    - name: Start nginx now and on boot
      ansible.builtin.service:
        name: nginx
        state: started
        enabled: true

  handlers:
    - name: Reload nginx
      ansible.builtin.service:
        name: nginx
        state: reloaded
```

وملف `site.conf.j2` جنبه:

```nginx
server {
    listen {{ http_port }};
    server_name {{ inventory_hostname }};
    root /usr/share/nginx/html;
}
```

الـ **handler** بيشتغل بس لو ملف الإعدادات اتغير فعلًا. يعني مفيش reload من غير لازمة.

## شغّله بأمان

```bash
ansible-playbook -i inventory.ini web.yml --syntax-check
ansible-playbook -i inventory.ini web.yml --check --diff
ansible-playbook -i inventory.ini web.yml --limit web1
ansible-playbook -i inventory.ini web.yml
```

الترتيب مقصود: فحص الكتابة، وبعدين تجربة من غير تنفيذ، وبعدين سيرفر واحد، وبعدين الكل.

## اقرا النتيجة صح

```text
web1 : ok=5  changed=4  unreachable=0  failed=0
web2 : ok=4  changed=0  unreachable=0  failed=0
```

لو شغّلت نفس الـ playbook تاني ولسه فيه `changed`، يبقى فيه task مش idempotent. السبب المعتاد هو `shell` أو `command`. استخدم module مخصوص، أو حدد `creates` و `changed_when`.

## حماية الباسوردات بـ Ansible Vault

```bash
ansible-vault create group_vars/db/vault.yml
ansible-playbook -i inventory.ini db.yml --ask-vault-pass
```

الملف بيتحفظ مشفّر، فتقدر ترفعه على Git. الباسورد بتاع الـ vault نفسه بره الـ repo.

## امتى تنقل لـ roles؟

لما الـ playbook يعدي 100 سطر، أو تحتاج نفس الخطوات في مشروع تاني:

```bash
ansible-galaxy role init roles/nginx
```

هيطلعلك فولدرات `tasks` و `handlers` و `templates` و `defaults`، وكل حاجة ليها مكانها.

## تمرين تطبيقي

1. اعمل سيرفرين بـ [Terraform](/blog/terraform-tutorial) أو على VirtualBox.
2. شغّل الـ playbook اللي فوق عليهم.
3. غيّر `http_port` لـ 8080 وشغّله تاني، ولاحظ إن الـ handler اشتغل.
4. شغّله مرة تالتة، ولازم تلاقي `changed=0`.

## أسئلة شائعة

### لسه محتاجين Ansible مع Docker و Kubernetes؟

أيوه. الـ nodes نفسها محتاجة تجهيز، وفيه شركات كتير عندها سيرفرات وأجهزة شبكات وقواعد بيانات بره الـ containers.

### Ansible مطلوب في شهادة معينة؟

هو أساس امتحان RHCE من Red Hat. لو ده هدفك، خد [RHCSA](/courses/rhcsa) الأول، وبعدين [كورس RHCE](/courses/rhce).
