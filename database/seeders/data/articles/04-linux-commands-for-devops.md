---
slug: linux-commands-for-devops
kind: lesson
tag: Linux
icon: terminal
title: أوامر Linux الأساسية لمهندس DevOps بأمثلة عملية
seo_title: أهم أوامر Linux لمهندس DevOps بالأمثلة
excerpt: أوامر Linux اللي هتستخدمها كل يوم على السيرفر: الملفات، البحث، اللوجز، العمليات، الشبكة والـ services، مع تمرين تشخيص كامل.
published_at: 2026-12-13
---
كل أداة في DevOps تقريبًا شغالة على Linux. الـ container عبارة عن process على Linux، والـ Kubernetes node سيرفر Linux. عشان كده الدرس ده هو أول خطوة، ومش محتاج تحفظه: افتح terminal وجرّب كل أمر.

## التنقل والتعامل مع الملفات

```bash
pwd                      # where am I
ls -lah                  # all files, with sizes
cd /var/log              # go to a folder, "cd -" goes back
mkdir -p app/config      # create nested folders
cp -r app app-backup     # copy a folder
mv old.conf new.conf     # rename or move
rm -i notes.txt          # delete, ask first
```

> خد بالك من `rm -rf`. مفيش سلة محذوفات. اكتب `ls` بنفس المسار الأول وشوف هتمسح إيه.

## قراءة الملفات والبحث فيها

```bash
less /etc/ssh/sshd_config           # page through a file, q to quit
tail -f /var/log/nginx/access.log   # follow a log live
grep -i "error" app.log             # lines that contain error
grep -rn "DB_HOST" /etc/myapp/      # search a folder, with line numbers
find /var/log -name "*.log" -size +100M
```

القوة الحقيقية في الـ pipe `|`، اللي بيدخّل ناتج أمر في أمر تاني. المثال ده بيطلع أكتر 5 عناوين IP بتكلم السيرفر:

```bash
awk '{print $1}' access.log | sort | uniq -c | sort -rn | head -5
```

اقراه من الشمال لليمين: خد العمود الأول، رتّبه، عد المكرر، رتّب من الأكبر، وهات أول 5.

## العمليات والموارد

| عايز تعرف | الأمر |
|---|---|
| مين واكل المعالج والذاكرة | `top` أو `htop` |
| process معين | `ps aux \| grep nginx` |
| الذاكرة الفاضية | `free -h` |
| مساحة الأقراص | `df -h` |
| أنهي فولدر كبير | `du -sh /var/* \| sort -h` |
| إيقاف process | `kill PID` |

ابدأ بـ `kill` العادي لأنه بيدّي التطبيق فرصة يقفل بنظام. استخدم `kill -9` بس لو مفيش حل تاني.

## إدارة الـ services بـ systemd

```bash
systemctl status nginx
sudo systemctl restart nginx
sudo systemctl enable --now nginx     # start now and on every boot
journalctl -u nginx --since "1 hour ago"
journalctl -u nginx -f                # follow
```

الأمرين `status` و `journalctl` هما أول حاجة تعملها لما service تقع. السبب غالبًا مكتوب قدامك.

## أوامر الشبكة

```bash
ip a                             # addresses of this machine
ss -tulpn                        # which ports are listening, and who
curl -I https://example.com      # response headers only
dig +short example.com           # what DNS answers
nc -zv db.internal 5432          # is the port open
```

لو عايز تفهم النتايج دي أعمق، كمّل في [أساسيات الشبكات لمهندس DevOps](/blog/networking-for-devops).

## الاتصال بسيرفر بعيد

```bash
ssh-keygen -t ed25519 -C "my-laptop"
ssh-copy-id user@10.0.0.5
ssh user@10.0.0.5
scp backup.tar.gz user@10.0.0.5:/tmp/
```

استخدم SSH keys بدل الباسورد، وما تبعتش الـ private key لأي حد. الملف اللي بتشاركه هو اللي آخره `.pub` بس.

## تمرين: الموقع مش بيفتح

![خطوات تشخيص موقع واقع على سيرفر Linux](/assets/blog/diagrams/linux-commands-for-devops.webp)

امشي بالترتيب ده، وهتوصل للسبب في معظم الحالات:

1. `systemctl status nginx`: الـ service شغالة ولا لأ؟
2. `ss -tulpn | grep :80`: فيه حد سامع على الـ port؟
3. `curl -I localhost`: السيرفر بيرد على نفسه؟ لو أيوه، المشكلة في الشبكة أو الـ firewall.
4. `df -h`: القرص مليان؟ ده سبب شائع جدًا ومحدش بيفكر فيه.
5. `journalctl -u nginx -n 50`: آخر 50 سطر من اللوج.

## أسئلة شائعة

### أتعلم على أنهي توزيعة؟

Ubuntu سهلة للبداية. لو هدفك RHCSA أو شركات كبيرة، اتعلم على Rocky Linux أو AlmaLinux لأنهم قريبين من Red Hat. الأوامر الأساسية واحدة.

### محتاج أسطّب Linux على جهازي؟

لأ. على Windows تقدر تستخدم WSL، أو virtual machine، أو سيرفر صغير على الـ Cloud.

الخطوة الجاية: [صلاحيات الملفات في Linux](/blog/linux-file-permissions)، وبعدها [Bash scripting](/blog/bash-scripting-tutorial).
