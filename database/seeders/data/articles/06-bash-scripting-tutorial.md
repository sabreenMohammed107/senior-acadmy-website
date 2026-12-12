---
slug: bash-scripting-tutorial
kind: lesson
tag: Linux
icon: terminal
title: درس Bash Scripting للمبتدئين: اكتب أول script أتمتة ينفع production
seo_title: درس Bash Scripting للمبتدئين بالعربي
excerpt: المتغيرات والشروط والـ loops والـ functions في Bash، وإزاي تكتب script نسخ احتياطي آمن بـ set -euo pipefail وتشغّله بـ cron.
published_at: 2026-12-13
---
أي أمر بتكتبه أكتر من مرتين يستاهل يبقى script. الدرس ده بيبدأ من أول سطر، وبيخلص بـ script نسخ احتياطي كامل تقدر تستخدمه.

## أول script

```bash
#!/usr/bin/env bash
set -euo pipefail

name="${1:-world}"
echo "Hello, ${name}"
```

احفظه باسم `hello.sh` وشغّله:

```bash
chmod +x hello.sh
./hello.sh Ali
```

السطر التاني هو أهم سطر في أي script:

- `-e` يوقف لو أمر فشل، بدل ما يكمل على غلط.
- `-u` يوقف لو استخدمت متغير مش متعرّف.
- `-o pipefail` يعتبر الـ pipe كله فاشل لو أي جزء فيه فشل.

## المتغيرات و quotes

```bash
backup_dir="/var/backups/app"
today="$(date +%F)"
file="${backup_dir}/db-${today}.sql.gz"
echo "Saving to: ${file}"
```

حط المتغير دايمًا بين `" "`. من غيرها، اسم ملف فيه مسافة هيتقسم لاتنين، ومع `rm` دي كارثة. وما تحطش مسافات حوالين علامة `=`.

## الشروط

```bash
if [[ ! -d "$backup_dir" ]]; then
  mkdir -p "$backup_dir"
fi

if ! systemctl is-active --quiet nginx; then
  echo "nginx is down" >&2
  exit 1
fi
```

| الشرط | المعنى |
|---|---|
| `-f file` | الملف موجود |
| `-d dir` | الفولدر موجود |
| `-z "$x"` | المتغير فاضي |
| `"$a" == "$b"` | نصين متساويين |
| `"$n" -gt 10` | رقم أكبر من |

كل أمر في Linux بيرجّع exit code. صفر يعني نجح، وأي رقم تاني يعني فشل. الـ CI بيعتمد على الرقم ده عشان يعرف يكمل ولا يقف.

## الـ loops

```bash
for host in web1 web2 web3; do
  echo "== ${host}"
  ssh "$host" uptime || echo "cannot reach ${host}" >&2
done

while read -r line; do
  echo "user: ${line}"
done < users.txt
```

لو عندك عشرات السيرفرات، دي اللحظة اللي تنقل فيها لـ [Ansible](/blog/ansible-tutorial) بدل loop على SSH.

## مشروع الدرس: نسخ احتياطي

![خطوات script النسخ الاحتياطي من القراءة لحد حذف القديم](/assets/blog/diagrams/bash-scripting-tutorial.webp)

```bash
#!/usr/bin/env bash
set -euo pipefail

src="${1:?usage: backup.sh <folder>}"
dest="/var/backups/app"
keep_days=7

log() { echo "$(date '+%F %T') $*"; }
trap 'log "FAILED at line $LINENO"' ERR

[[ -d "$src" ]] || { log "no such folder: $src"; exit 1; }
mkdir -p "$dest"

file="${dest}/$(basename "$src")-$(date +%F-%H%M).tar.gz"
tar -czf "$file" -C "$(dirname "$src")" "$(basename "$src")"
tar -tzf "$file" > /dev/null        # the archive can be read back

find "$dest" -name '*.tar.gz' -mtime +"$keep_days" -delete
log "OK ${file} ($(du -h "$file" | cut -f1))"
```

إيه اللي مخليه ينفع production؟

- بيوقف برسالة واضحة لو نسيت الـ argument.
- الـ `trap` بيقولك السطر اللي فشل.
- بيتأكد إن الـ archive بيتقرا، لأن backup محدش جربه مش backup.
- بيمسح القديم عشان القرص ما يتمليش.

## شغّله أوتوماتيك بـ cron

```bash
crontab -e
# every day at 02:30
30 2 * * * /opt/scripts/backup.sh /srv/app >> /var/log/app-backup.log 2>&1
```

الـ cron مش بيقرا إعدادات الـ shell بتاعتك، فاستخدم مسارات كاملة دايمًا. ودي أشهر إجابة لسؤال "بيشتغل بإيدي ومش بيشتغل في cron".

## عادات توفر عليك وقت

1. شغّل [ShellCheck](https://www.shellcheck.net/) على كل script، وحطه في الـ CI.
2. للتتبع استخدم `bash -x script.sh`.
3. جرّب بـ `echo` قبل أي أمر بيمسح.
4. ما تكتبش باسورد جوه الـ script. خده من environment variable أو secret manager.

## أسئلة شائعة

### إمتى أستخدم Python بدل Bash؟

لما تحتاج تتعامل مع JSON معقد أو APIs، أو الـ script يعدي حوالي 100 سطر. Bash ممتاز في تجميع أوامر، وضعيف في معالجة البيانات.

### الفرق بين sh و bash؟

`sh` أبسط وموجود في كل مكان، حتى الـ images الصغيرة. مميزات زي `[[ ]]` محتاجة `bash`.

بعد كده احفظ الـ scripts بتاعتك في [Git](/blog/git-tutorial).
