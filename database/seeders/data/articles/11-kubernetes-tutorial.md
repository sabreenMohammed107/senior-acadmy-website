---
slug: kubernetes-tutorial
kind: lesson
tag: Kubernetes
icon: wheel
title: شرح Kubernetes بالعربي للمبتدئين: Pods و Deployments و Services عملي
seo_title: شرح Kubernetes بالعربي للمبتدئين
excerpt: افهم Kubernetes من المشكلة اللي بيحلها، ومكونات الـ cluster، وانشر أول تطبيق على جهازك بـ kubectl مع scaling وتحديث و rollback.
published_at: 2026-08-19
---
لو عندك container واحد على سيرفر واحد، Docker كفاية. المشكلة بتبدأ مع عشرات الـ containers: مين يشغّل البديل لو واحد وقع الساعة 3 الفجر؟ ومين يوزّع الحمل؟ ده شغل Kubernetes، واختصاره K8s.

## الفكرة الأساسية: الحالة المطلوبة

إنت مش بتقول لـ Kubernetes "شغّل container". بتقوله "عايز دايمًا 3 نسخ شغالة". هو بيقارن الواقع باللي طلبته طول الوقت، ولو نسخة وقعت بيعمل غيرها من نفسه.

## مكونات الـ cluster

![مكونات Kubernetes cluster بين الـ control plane والـ worker nodes](/assets/blog/diagrams/kubernetes-tutorial.webp)

**Control plane**، وده العقل:

- **API server:** الباب الوحيد. كل الأوامر بتعدي منه.
- **etcd:** الداتابيز اللي فيها حالة الـ cluster كلها.
- **Scheduler:** بيختار كل pod يشتغل على أنهي node.
- **Controller manager:** بيقرّب الواقع من المطلوب.

**Worker nodes**، ودي السيرفرات اللي بتشغّل تطبيقاتك، وعلى كل واحدة **kubelet** و container runtime.

## المصطلحات اللي لازم تعرفها

| المصطلح | المعنى ببساطة |
|---|---|
| Pod | أصغر وحدة، فيها container أو أكتر |
| Deployment | بيحافظ على عدد النسخ وبيدير التحديثات |
| Service | عنوان ثابت قدام pods بتتغير |
| ConfigMap و Secret | الإعدادات والبيانات الحساسة |
| Namespace | تقسيم الـ cluster لفرق أو بيئات |
| Ingress و Gateway API | دخول الـ traffic من بره |

## شغّل cluster على جهازك

محتاج Docker و [kubectl](https://kubernetes.io/docs/tasks/tools/) و [kind](https://kind.sigs.k8s.io/) أو minikube:

```bash
kind create cluster --name lab
kubectl get nodes
```

## انشر أول تطبيق

ملف `web.yaml`:

```yaml
apiVersion: apps/v1
kind: Deployment
metadata:
  name: web
spec:
  replicas: 3
  selector:
    matchLabels:
      app: web
  template:
    metadata:
      labels:
        app: web
    spec:
      containers:
        - name: web
          image: nginx:1.28
          ports:
            - containerPort: 80
          resources:
            requests:
              cpu: 50m
              memory: 64Mi
            limits:
              memory: 128Mi
          readinessProbe:
            httpGet:
              path: /
              port: 80
---
apiVersion: v1
kind: Service
metadata:
  name: web
spec:
  selector:
    app: web
  ports:
    - port: 80
      targetPort: 80
```

```bash
kubectl apply -f web.yaml
kubectl get pods -o wide
kubectl port-forward svc/web 8080:80    # open http://localhost:8080
```

الـ Service بيلاقي الـ pods عن طريق الـ label `app: web`. لو الـ label مش متطابق، الـ Service هيفضل فاضي من غير أي رسالة خطأ، ودي غلطة مشهورة.

## شوف الإصلاح الذاتي بعينك

```bash
kubectl delete pod -l app=web --wait=false
kubectl get pods -w
```

هتلاقي pods جديدة بتطلع بدل اللي مسحتها. ده الـ Deployment بيرجّع الحالة المطلوبة.

## Scaling وتحديث و rollback

```bash
kubectl scale deployment web --replicas=5
kubectl set image deployment/web web=nginx:1.29
kubectl rollout status deployment/web
kubectl rollout undo deployment/web
```

التحديث بيتم بالتدريج: pod جديد يبقى جاهز، وبعدين القديم يقفل. عشان كده الـ [readiness probe](/blog/k8s-probes) مهم جدًا.

> في الشغل الحقيقي ما تعدّلش بـ `scale` و `set image`. غيّر الملف في Git وسيب [GitOps](/blog/argocd-gitops-tutorial) ينفذ.

## أوامر kubectl اليومية

```bash
kubectl get pods -A
kubectl describe pod POD_NAME      # read Events at the bottom
kubectl logs POD_NAME -f
kubectl logs POD_NAME --previous   # the crashed container
kubectl exec -it POD_NAME -- sh
kubectl explain deployment.spec.strategy
```

## ملاحظة عن Ingress

مشروع **Ingress NGINX** اللي كان منتشر جدًا اتقاعد في مارس 2026، ومبقاش بينزله إصلاحات. لو بتبدأ جديد، بص على **Gateway API** أو controller بيتصان. مبدأ الـ Ingress نفسه لسه موجود، والكلام هنا عن الـ controller ده بالذات. التفاصيل على [مدونة Kubernetes](https://kubernetes.io/blog/2026/04/22/kubernetes-v1-36-release/).

## أسئلة شائعة

### لازم أتعلم Docker قبل Kubernetes؟

أيوه. على الأقل تعرف تبني image وتشغّلها وتقرا لوج الـ container.

### كل مشروع محتاج Kubernetes؟

لأ. تطبيق صغير على سيرفر واحد بـ [Docker Compose](/blog/docker-compose-tutorial) أبسط وأرخص. Kubernetes بيستاهل لما يبقى عندك services كتير وفريق يديره.

بعد كده اتعلم تصلّح أشهر عطل: [CrashLoopBackOff](/blog/kubernetes-crashloopbackoff).
