---
slug: python-for-devops
kind: lesson
tag: Python
icon: terminal
title: Python لمهندس DevOps: اللي محتاجه فعلًا بـ 5 scripts عملية
seo_title: تعلم Python لمهندس DevOps بأمثلة
excerpt: مش محتاج تبقى مبرمج. ملفات و JSON و APIs و AWS، وإمتى تسيب Bash وتكتب Python.
published_at: 2026-06-10
---
معظم شغل DevOps بـ Python scripts من 50 سطر: تقرا ملف، وتكلم API، وتاخد قرار. مش محتاج frameworks ولا classes معقدة.

## Bash ولا Python؟

| استخدم Bash | استخدم Python |
|---|---|
| تشغيل أوامر ورا بعض | JSON أو YAML أو API |
| أقل من 30 سطر | شروط وقوايم كتير |
| على أي سيرفر من غير تسطيب | محتاج tests |

## جهّز المكان

```bash
python3 -m venv .venv
source .venv/bin/activate
pip install requests boto3 pyyaml
```

## 1. افحص كذا موقع

```python
import sys
import requests

URLS = ["https://example.com/health", "https://api.example.com/health"]
failed = 0

for url in URLS:
    try:
        r = requests.get(url, timeout=5)
        ok = r.status_code == 200
        print(f"{'OK  ' if ok else 'FAIL'} {url} {r.status_code}")
    except requests.RequestException as e:
        ok = False
        print(f"FAIL {url} {e}")
    failed += not ok

sys.exit(1 if failed else 0)
```

`timeout` ضروري، لأن `requests` من غيره ممكن يستنى للأبد. و `sys.exit(1)` هو اللي بيخلي الـ pipeline يفشل.

## 2. عدّل YAML

```python
import yaml
from pathlib import Path

path = Path("values-prod.yaml")
data = yaml.safe_load(path.read_text())
data["image"]["tag"] = "1.5.0"
path.write_text(yaml.safe_dump(data, sort_keys=False))
```

`safe_load` مش `load`. والتعليقات في الملف هتضيع، لو مهمة استخدم `ruamel.yaml`.

## 3. حلل لوج

```python
import json
from collections import Counter

errors = Counter()
with open("app.log") as f:
    for line in f:
        try:
            row = json.loads(line)
        except json.JSONDecodeError:
            continue
        if row.get("level") == "error":
            errors[row.get("msg", "?")] += 1

for msg, n in errors.most_common(10):
    print(n, msg)
```

القراية سطر سطر بتخليه يشتغل على ملف 10 جيجا من غير ما يملا الذاكرة.

## 4. دوّر على ديسكات AWS المنسية

```python
import boto3

ec2 = boto3.client("ec2")
pages = ec2.get_paginator("describe_volumes").paginate(
    Filters=[{"Name": "status", "Values": ["available"]}]
)
for page in pages:
    for v in page["Volumes"]:
        print(v["VolumeId"], v["Size"], "GiB", v["CreateTime"].date())
```

الـ paginator مهم: من غيره هتاخد أول صفحة بس وتفتكر إن ده كل اللي عندك.

## 5. شغّل أمر وخد نتيجته

```python
import subprocess

result = subprocess.run(
    ["kubectl", "get", "pods", "-o", "name"],
    capture_output=True, text=True, check=True, timeout=30,
)
print(len(result.stdout.splitlines()), "pods")
```

مرر الأمر كقايمة مش نص واحد بـ `shell=True`، عشان محدش يحقن أمر جواه. و `check=True` بيرمي exception لو فشل.

## خلي السكريبت ينفع غيرك

```python
import argparse

p = argparse.ArgumentParser(description="Delete old snapshots")
p.add_argument("--days", type=int, default=30)
p.add_argument("--dry-run", action="store_true")
args = p.parse_args()
```

أي سكريبت بيمسح حاجة لازم يبقى فيه `--dry-run`.

## خطة التعلم

أسبوعين للأساس: متغيرات، و lists و dicts، و `for` و `if`، و functions، والملفات، والأخطاء. وبعدها حوّل script عندك من [Bash](/blog/bash-scripting-tutorial) لـ Python. هتتعلم من ده أكتر من أي كورس.
