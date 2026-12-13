---
slug: jenkins-pipeline-tutorial
kind: lesson
tag: CI/CD
icon: pipeline
title: درس Jenkins Pipeline: اكتب Jenkinsfile كامل من build لحد deploy
seo_title: شرح Jenkins Pipeline و Jenkinsfile بالعربي
excerpt: Jenkinsfile عملي فيه build واختبارات و Docker و credentials وموافقة قبل production، مع شرح الـ agents وأشهر المشاكل وحلها.
published_at: 2026-06-20
---
Jenkins من أقدم أدوات الـ CI/CD ولسه موجود في شركات كتير، خصوصًا اللي بتشغّل كل حاجة على سيرفراتها. في الدرس ده هتكتب pipeline كامل كملف جوه الـ repo.

لو المفهوم نفسه جديد عليك، ابدأ بـ [شرح CI/CD](/blog/ci-cd-explained).

## Jenkins بيشتغل إزاي؟

![الـ controller والـ agents ومراحل Jenkins pipeline](/assets/blog/diagrams/jenkins-pipeline-tutorial.webp)

- **Controller:** الواجهة والجدولة وحفظ النتايج. ما تشغّلش عليه builds.
- **Agents:** الأجهزة أو الـ containers اللي بتنفذ الشغل.
- **Jenkinsfile:** وصف الـ pipeline، محفوظ في Git مع الكود ويتراجع زيه.

## شغّل Jenkins للتجربة

```bash
docker run -d --name jenkins -p 8080:8080 -p 50000:50000 \
  -v jenkins_home:/var/jenkins_home jenkins/jenkins:lts
docker exec jenkins cat /var/jenkins_home/secrets/initialAdminPassword
```

افتح `http://localhost:8080` واختار الـ suggested plugins. ده للتعلم بس. في الشغل حطه ورا HTTPS وما تفتحوش للإنترنت.

## أبسط Jenkinsfile

```groovy
pipeline {
    agent any
    stages {
        stage('Hello') {
            steps {
                sh 'echo "Building ${BRANCH_NAME:-local}"'
            }
        }
    }
}
```

اعمل job نوعه **Multibranch Pipeline** ووصّله بالـ repo. Jenkins هيلاقي الملف في كل branch ويشغّله لوحده.

## pipeline كامل لتطبيق Docker

```groovy
pipeline {
    agent { label 'docker' }

    options {
        timeout(time: 30, unit: 'MINUTES')
        disableConcurrentBuilds()
        buildDiscarder(logRotator(numToKeepStr: '20'))
    }

    environment {
        IMAGE = "registry.example.com/shop/api:${env.GIT_COMMIT.take(8)}"
    }

    stages {
        stage('Build') {
            steps { sh 'docker build -t "$IMAGE" .' }
        }
        stage('Verify') {
            parallel {
                stage('Tests') {
                    steps { sh 'docker run --rm "$IMAGE" pytest -q' }
                }
                stage('Scan') {
                    steps { sh 'trivy image --exit-code 1 --severity CRITICAL "$IMAGE"' }
                }
            }
        }
        stage('Push') {
            when { branch 'main' }
            steps {
                withCredentials([usernamePassword(credentialsId: 'registry',
                        usernameVariable: 'REG_USER', passwordVariable: 'REG_PASS')]) {
                    sh 'echo "$REG_PASS" | docker login registry.example.com -u "$REG_USER" --password-stdin'
                    sh 'docker push "$IMAGE"'
                }
            }
        }
        stage('Approve') {
            when { branch 'main' }
            steps { input message: 'Deploy to production?', ok: 'Deploy' }
        }
        stage('Deploy') {
            when { branch 'main' }
            steps {
                sh 'kubectl set image deployment/api api="$IMAGE"'
                sh 'kubectl rollout status deployment/api --timeout=120s'
            }
        }
    }

    post {
        failure { echo "Failed: ${env.BUILD_URL}" }
        always  { sh 'docker logout registry.example.com || true' }
    }
}
```

## ليه كتبناه كده؟

- **tag بالـ commit:** كل image معروف جاية من أنهي كود، والرجوع سهل.
- **`parallel`:** الاختبارات والفحص مع بعض، فالوقت أقل.
- **`withCredentials` و quotes مفردة:** الباسورد بيتقرا من الـ shell مش من Groovy، وده بيقلل فرصة إنه يظهر في اللوج.
- **`when { branch 'main' }`:** باقي الـ branches بتتبني وتتختبر من غير نشر.
- **`rollout status`:** الـ pipeline يفشل لو النسخة ما قامتش، بدل ما يقول نجح وهو واقع.

> خطوة `input` بتحجز الـ agent طول الانتظار في المثال ده. في مشروع كبير، استخدم `agent none` في الأول وحدد agent لكل stage ما عدا الموافقة.

## أشهر المشاكل

| المشكلة | السبب المعتاد |
|---|---|
| `docker: not found` | الـ agent مفيهوش Docker، أو الـ label غلط |
| الـ build واقف على pending | مفيش agent فاضي بالـ label ده |
| `Permission denied` على docker.sock | user بتاع Jenkins مش في جروب docker |
| القرص مليان | builds و images قديمة محدش بينضفها |
| الـ webhook مش شغال | GitHub مش قادر يوصل لعنوان Jenkins |

## نصايح للشغل الحقيقي

1. كتّر الـ agents المؤقتة (container لكل build) بدل سيرفر ثابت بيتلخبط مع الوقت.
2. حدّث Jenkins والـ plugins بانتظام، لأن الـ plugins من أشهر مصادر الثغرات.
3. الكود المتكرر بين المشاريع يتحط في Shared Library.
4. خد backup لـ `jenkins_home`، وجرّب ترجّعه.

## أسئلة شائعة

### لسه فيه لازمة أتعلم Jenkins؟

أيوه لو الشركات اللي بتقدّم عليها بتستخدمه، وده شائع. ولو بتبدأ مشروعك على GitHub، [GitHub Actions](/blog/github-actions-tutorial) أسرع في البداية.

### الفرق بين Declarative و Scripted؟

الـ Declarative هو اللي استخدمناه: شكله ثابت وأسهل في القراءة. الـ Scripted كود Groovy كامل ومرن أكتر. ابدأ بالأول.
