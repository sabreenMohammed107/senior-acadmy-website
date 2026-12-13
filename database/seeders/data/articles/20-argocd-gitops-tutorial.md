---
slug: argocd-gitops-tutorial
kind: lesson
tag: GitOps
icon: branch
title: شرح GitOps و ArgoCD بالعربي: خلي Git يدير الـ Kubernetes بتاعك
seo_title: شرح GitOps و ArgoCD بالعربي عملي
excerpt: يعني إيه GitOps، وإزاي تسطّب ArgoCD وتنشر أول Application، وتفهم sync و drift و self-heal، وتعمل rollback بـ git revert.
published_at: 2026-03-10
---
مين غيّر عدد النسخ في production امبارح؟ لو الإجابة "مش عارفين"، إنت محتاج GitOps. الفكرة إن Git هو المصدر الوحيد للحقيقة، وفيه أداة جوه الـ cluster بتخلي الواقع زي اللي مكتوب.

## الفرق بين الـ push والـ pull

- **Push (الطريقة المعتادة):** الـ pipeline بيعمل `kubectl apply`. يعني الـ CI معاه مفتاح الـ production.
- **Pull (GitOps):** ArgoCD جوه الـ cluster بيتابع الـ repo ويسحب التغيير. الـ CI مش محتاج يوصل للـ cluster خالص.

![مسار GitOps من الـ commit إلى ArgoCD ثم Kubernetes](/assets/blog/diagrams/argocd-gitops-tutorial.webp)

الـ CI شغله يبني الـ image ويكتب رقمها الجديد في Git. الباقي على ArgoCD.

## هتكسب إيه؟

1. كل تغيير عليه اسم وتاريخ ومراجعة.
2. الرجوع بقى `git revert`.
3. لو حد عدّل بإيده، هيبان فورًا.
4. لو الـ cluster ضاع، تقدر ترجّع التطبيقات من الـ repo. البيانات نفسها محتاجة backup لوحدها.

## سطّب ArgoCD

على cluster للتجربة زي kind (راجع [شرح Kubernetes](/blog/kubernetes-tutorial)):

```bash
kubectl create namespace argocd
kubectl apply -n argocd --server-side --force-conflicts \
  -f https://raw.githubusercontent.com/argoproj/argo-cd/stable/manifests/install.yaml
kubectl wait -n argocd --for=condition=Available deploy --all --timeout=300s
kubectl port-forward -n argocd svc/argocd-server 8081:443
```

وفي terminal تاني هات الباسورد:

```bash
kubectl get secret argocd-initial-admin-secret -n argocd \
  -o jsonpath='{.data.password}' | base64 -d
```

افتح `https://localhost:8081` وادخل باسم `admin`. غيّر الباسورد، وبعدين امسح الـ secret ده.

## شكل الـ repo

الأفضل repo للإعدادات منفصل عن repo الكود:

```text
shop-config/
  base/
    deployment.yaml
    service.yaml
    kustomization.yaml
  overlays/
    staging/kustomization.yaml
    prod/kustomization.yaml
```

الـ Kustomize بيخلي الأساس واحد، والفروق بس (رقم الـ image وعدد النسخ) في كل overlay.

## أول Application

```yaml
apiVersion: argoproj.io/v1alpha1
kind: Application
metadata:
  name: shop-staging
  namespace: argocd
spec:
  project: default
  source:
    repoURL: https://github.com/your-org/shop-config.git
    targetRevision: main
    path: overlays/staging
  destination:
    server: https://kubernetes.default.svc
    namespace: shop-staging
  syncPolicy:
    automated:
      prune: true
      selfHeal: true
    syncOptions:
      - CreateNamespace=true
```

- **`automated`:** ينفذ من غير ما تدوس Sync.
- **`prune`:** لو مسحت ملف من Git، يمسح المورد من الـ cluster.
- **`selfHeal`:** لو حد عدّل بإيده، يرجّعه زي Git.

> ابدأ في production من غير `prune`، لحد ما تتأكد إن الـ repo كامل. مسح فولدر بالغلط مع `prune` معناه مسح التطبيق.

## شوف self-heal بنفسك

```bash
kubectl scale deployment shop -n shop-staging --replicas=10
kubectl get deployment shop -n shop-staging -w
```

خلال ثواني العدد هيرجع للي في Git. لو عندك HPA بيغيّر عدد النسخ، شيل سطر `replicas` من الملف عشان ما يتخانقوش.

## اربطه بالـ CI

آخر خطوة في [الـ pipeline](/blog/github-actions-tutorial) بتعدّل رقم الـ image بدل ما تنشر:

```bash
cd shop-config/overlays/staging
kustomize edit set image shop=ghcr.io/your-org/shop:${GIT_SHA}
git commit -am "shop: deploy ${GIT_SHA} to staging"
git push
```

للـ production اعمل pull request بنفس التعديل، والموافقة عليه هي موافقة النشر.

## الحالات اللي هتشوفها

| الحالة | معناها |
|---|---|
| Synced | الـ cluster زي Git |
| OutOfSync | فيه فرق لسه ما اتنفذش |
| Healthy | الموارد شغالة |
| Progressing | التحديث ماشي |
| Degraded | اتنفذ بس مش شغال، زي [CrashLoopBackOff](/blog/kubernetes-crashloopbackoff) |

خد بالك: Synced مش معناها إن التطبيق سليم. لازم تبص على الاتنين.

## الـ secrets تروح فين؟

ما ترفعش Kubernetes Secret عادي على Git، لأن base64 مش تشفير. استخدم External Secrets Operator مع secret manager، أو Sealed Secrets.

## أسئلة شائعة

### ArgoCD ولا Flux؟

الاتنين ممتازين. ArgoCD عنده واجهة واضحة بتسهّل الفهم على الفريق. Flux أخف وبيتدار من الملفات بس.

### GitOps بيلغي الـ CI؟

لأ، بيكمله. الـ CI يبني ويختبر، و GitOps ينشر. راجع [شرح CI/CD](/blog/ci-cd-explained) لو الفرق مش واضح.
