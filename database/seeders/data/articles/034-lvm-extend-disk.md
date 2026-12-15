---
slug: lvm-extend-disk
kind: lesson
tag: Linux
icon: terminal
title: شرح LVM: كبّر الديسك على Linux من غير ما توقف السيرفر
seo_title: شرح LVM وتكبير الديسك في Linux
excerpt: يعني إيه PV و VG و LV، والأوامر بالترتيب لتكبير الديسك على سيرفر شغال، سواء بـ LVM أو partition عادي على الكلاود.
published_at: 2025-08-08
---
الديسك قرب يخلص، وكبّرته من لوحة الكلاود أو من VMware، وبرضه `df -h` لسه بيقول الحجم القديم. ده طبيعي، لأن فيه كذا طبقة لازم كل واحدة تعرف إن الحجم اتغير.

## الطبقات

| الطبقة | يعني إيه |
|---|---|
| Disk | القرص نفسه، زي `/dev/sda` |
| Partition | جزء منه، زي `/dev/sda3` |
| PV | الـ partition لما LVM يستلمه |
| VG | مخزن بيجمع كذا PV |
| LV | حتة من المخزن بتستخدمها كديسك |
| Filesystem | ext4 أو xfs فوق الـ LV |

ميزة LVM إن المخزن ممكن يكبر من أكتر من ديسك، والـ LV تكبر وهي شغالة.

## اعرف إنت فين

```bash
lsblk -f
df -hT /
```

لو شايف اسم زي `/dev/mapper/ubuntu--vg-ubuntu--lv` يبقى عندك LVM. لو `/dev/sda1` مباشرة، روح للجزء اللي بعد كده.

> خد snapshot للديسك قبل أي خطوة. الأوامر دي آمنة، بس رقم غلط واحد ممكن يضيّع الداتا.

## مع LVM

```bash
sudo growpart /dev/sda 3                 # 1. partition
sudo pvresize /dev/sda3                  # 2. PV
sudo vgs                                 # free space now
sudo lvextend -r -l +100%FREE /dev/ubuntu-vg/ubuntu-lv
```

`-r` بتكبّر الـ filesystem كمان في نفس الأمر. ولاحظ المسافة بين `/dev/sda` و `3` في `growpart`.

لو مش عايز تاخد المساحة كلها، استخدم `-L +20G`، وسيب الباقي احتياطي.

## من غير LVM

```bash
sudo growpart /dev/sda 1
sudo resize2fs /dev/sda1      # ext4
sudo xfs_growfs /             # xfs
```

ext4 بياخد اسم الـ device، و xfs بياخد مكان الـ mount. ده أكتر فرق بيلخبط الناس.

## ضيف ديسك جديد بالكامل

```bash
sudo pvcreate /dev/sdb
sudo vgextend ubuntu-vg /dev/sdb
sudo lvextend -r -L +50G /dev/ubuntu-vg/ubuntu-lv
```

خد بالك: كده الـ LV متوزعة على ديسكين، ولو واحد فيهم ضاع، الداتا كلها ضاعت.

## مشاكل بتقابلك

- **growpart بيقول NOCHANGE:** السيرفر لسه مش شايف الحجم الجديد. اعمل rescan بـ `echo 1 | sudo tee /sys/class/block/sda/device/rescan`.
- **no space left أثناء growpart:** الديسك مليان لدرجة إنه مش قادر يكتب ملف مؤقت. [فضّي شوية مساحة](/blog/linux-disk-full) الأول.
- **عايز أصغّر الديسك:** xfs ما بيصغرش خالص، و ext4 لازم يتعمله unmount. الأسهل تعمل ديسك جديد وتنقل الداتا.
