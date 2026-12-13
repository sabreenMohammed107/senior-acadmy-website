---
slug: ansible-roles-vault
kind: lesson
tag: Ansible
icon: layers
title: شرح Ansible roles و Vault: رتّب الـ playbooks واحمي الباسوردات
seo_title: شرح Ansible roles و Ansible Vault
excerpt: حوّل playbook طويل لـ roles، واستخدم templates و handlers صح، وشفّر الأسرار بـ ansible-vault.
published_at: 2025-09-05
---
الـ playbook بدأ بـ 20 سطر، ودلوقتي 400 ومحدش عايز يلمسه. الـ roles بتقسمه لقطع ليها شكل ثابت، و Vault بيخليك ترفعه على Git من غير خوف.

لو لسه ما كتبتش playbook، ابدأ من [درس Ansible](/blog/ansible-tutorial).

## شكل الـ role

```bash
ansible-galaxy role init roles/web
```

```text
roles/web/
  defaults/main.yml    # easy to override
  tasks/main.yml
  handlers/main.yml
  templates/site.conf.j2
  vars/main.yml        # hard to override
```

`roles/web/defaults/main.yml`:

```yaml
web_port: 80
web_domain: example.com
```

`roles/web/tasks/main.yml`:

```yaml
- name: Install nginx
  ansible.builtin.apt:
    name: nginx
    state: present
    update_cache: true
    cache_valid_time: 3600

- name: Site config
  ansible.builtin.template:
    src: site.conf.j2
    dest: /etc/nginx/conf.d/site.conf
    mode: "0644"
  notify: Reload nginx

- name: Check the whole config
  ansible.builtin.command: nginx -t
  changed_when: false
```

`roles/web/handlers/main.yml`:

```yaml
- name: Reload nginx
  ansible.builtin.service:
    name: nginx
    state: reloaded
```

الـ handler بيشتغل مرة واحدة في الآخر، وبس لو الملف اتغير فعلًا.

وبقى `site.yml` كله:

```yaml
- hosts: web
  become: true
  roles:
    - role: common
    - role: web
      vars:
        web_domain: shop.example.com
```

## المتغيرات مكانها فين؟

| المكان | لإيه |
|---|---|
| `defaults/` | قيم أي حد يقدر يغيّرها |
| `group_vars/prod/` | قيم بيئة كاملة |
| `host_vars/web1/` | سيرفر واحد |
| `vars/` | ثوابت الـ role |
| `-e` في الأمر | بتكسب الكل |

## Vault للأسرار

```bash
ansible-vault create group_vars/prod/vault.yml
```

```yaml
vault_db_password: "S3cret"
```

وفي ملف عادي جنبه، `group_vars/prod/vars.yml`:

```yaml
db_password: "{{ vault_db_password }}"
```

كده لما حد يدوّر على `db_password` هيلاقيها، ويعرف إن قيمتها في الـ vault.

```bash
ansible-playbook site.yml --ask-vault-pass
ansible-playbook site.yml --vault-password-file ~/.vault_pass
ansible-vault edit group_vars/prod/vault.yml
```

وفي أي task بتستخدم السر، ضيف `no_log: true`، وإلا ممكن يتطبع على الشاشة.

## جرّب قبل ما تنفذ

```bash
ansible-playbook site.yml --check --diff --limit web1
ansible-lint
```

`--check` مش بيغيّر حاجة، و `--diff` بيوريك الفرق في الملفات، و `--limit` سيرفر واحد.

ولو عندك 20 سيرفر، ما تحدثهمش مرة واحدة:

```yaml
- hosts: web
  serial: "25%"
  max_fail_percentage: 0
```

## role جاهزة ولا أكتبها؟

Ansible Galaxy فيها آلاف. للحاجات المعقدة زي PostgreSQL، خد واحدة معروفة وثبّت إصدارها في `requirements.yml`. للحاجات الصغيرة اكتبها بنفسك، 30 سطر فاهمهم أحسن من role فيها 200 متغير.
