---
slug: helm-tutorial
kind: lesson
tag: Kubernetes
icon: wheel
title: درس Helm للمبتدئين: نزّل واعمل chart لتطبيقك
seo_title: شرح Helm بالعربي للمبتدئين
excerpt: تسطيب chart جاهز، وكتابة chart بتاعك بـ values لكل بيئة، والترقية والرجوع، وغلطات بتكسر الـ upgrade.
published_at: 2026-03-08
---
تطبيقك محتاج Deployment و Service و Ingress و ConfigMap، ونفسهم لـ staging بأرقام مختلفة. بدل ما تنسخ الملفات، Helm بيخليها قالب واحد وقيم مختلفة لكل بيئة.

## سطّب حاجة جاهزة

```bash
helm repo add prometheus-community https://prometheus-community.github.io/helm-charts
helm repo update
helm show values prometheus-community/kube-prometheus-stack > values.yaml
helm upgrade --install monitoring prometheus-community/kube-prometheus-stack \
  -n monitoring --create-namespace -f values.yaml --version <version>
```

دايمًا شوف الـ values الأول، وثبّت الإصدار بـ `--version`.

## اعمل chart بتاعك

```bash
helm create chart
```

هيطلعلك ملفات كتير. ابدأ بالمهم:

```text
chart/
  Chart.yaml
  values.yaml
  templates/
    deployment.yaml
    service.yaml
```

جزء من `templates/deployment.yaml`:

```yaml
spec:
  replicas: {{ .Values.replicas }}
  template:
    metadata:
      annotations:
        checksum/config: {{ include (print $.Template.BasePath "/configmap.yaml") . | sha256sum }}
    spec:
      containers:
        - name: api
          image: "{{ .Values.image.repository }}:{{ .Values.image.tag }}"
          resources:
            {{- toYaml .Values.resources | nindent 12 }}
```

سطر `checksum/config` بيخلي الـ pods تتعمل من جديد لما الـ ConfigMap يتغير.

`values.yaml` للافتراضي، و `values-prod.yaml` للفروق بس:

```yaml
replicas: 4
image:
  tag: 1.4.0
```

## شوف قبل ما تنفذ

```bash
helm lint ./chart
helm template api ./chart -f values-prod.yaml | less
helm diff upgrade api ./chart -f values-prod.yaml   # plugin
```

`helm template` بيطبع الـ YAML النهائي، وده أسرع طريقة تلاقي غلطة في المسافات.

## رقّي وارجع

```bash
helm upgrade --install api ./chart -f values-prod.yaml --atomic --timeout 5m
helm history api
helm rollback api 6
```

`--atomic` بترجع لوحدها لو الترقية فشلت.

## مشاكل معروفة

- **another operation (install/upgrade/rollback) is in progress:** عملية قديمة اتقطعت. شوف `helm history` وارجع لآخر نسخة سليمة.
- **field is immutable:** غيّرت `selector` في Deployment. لازم الـ Deployment يتمسح ويتعمل.
- **الـ CRDs ما اتحدثتش:** Helm بيسطبها أول مرة بس. راجع تعليمات الـ chart قبل أي ترقية كبيرة.
- **حد عدّل بـ kubectl:** التعديل هيضيع أو يعمل conflict. غيّر في الـ values بس.

## نصايح

- ما تحطش كل حاجة في values. قالب فيه 200 اختيار أصعب من الملفات الأصلية.
- الأسرار ما تتكتبش في `values.yaml` وتترفع على Git.
- لو الفروق بين البيئات بسيطة، ممكن [Kustomize](/blog/kustomize-vs-helm) يبقى أسهل.

والأحسن إن محدش يشغّل `helm upgrade` من جهازه: خلي [Argo CD](/blog/argocd-gitops-tutorial) يعملها من Git.
