<?php

/*
 * The 25 projects of the DevOps Workshop Advanced Diploma (course slug: devops-workshop),
 * grouped into 8 stages.
 *
 * projects: keyed by their number in the syllabus: 1 – 9 are the Live lecture projects,
 *           10 – 17 the recorded ones and 18 – 25 the case studies.
 * stages:   [title, icon, goal, project numbers]. Every stage has one project of each kind, in
 *           the syllabus order; stage 8 has two lecture projects (9 lectures, 8 stages).
 *           Recorded projects 14 – 16 go with the lecture project on the same topic.
 *           The goal is kept here for reference only: a stage row has no field for it.
 */

$lecture = fn (string $title, string $body) => ['kind' => 'lecture', 'title' => $title, 'body' => $body];
$recorded = fn (string $title, string $body) => ['kind' => 'recorded', 'title' => $title, 'body' => $body];
$case = fn (string $title, string $body) => ['kind' => 'case_study', 'title' => $title, 'body' => $body];

return [
    'projects' => [
        1 => $lecture('Building a Multi-Tier Java Web Application On-Premises', 'تطبيق Java متعدد الطبقات محليًا: Nginx و Tomcat و MySQL و Memcached و RabbitMQ على VMs بـ Vagrant.'),
        2 => $lecture('Enterprise Infrastructure Monitoring with Nagios and Zabbix', 'مراقبة بنية كاملة بـ Nagios و Zabbix و SNMP مع plugins مخصصة بـ Bash/Python.'),
        3 => $lecture('Deploying a Profile Web Application on AWS (IaaS & Cloud-Native Services)', 'نشر تطبيق على AWS باستخدام EC2 و VPC و RDS و S3 و Route 53.'),
        4 => $lecture('Building and Configuring the AWX Ansible Automation Management Platform', 'بناء منصة AWX وربطها بـ Git لتشغيل playbooks و roles على السيرفرات.'),
        5 => $lecture('Containerizing a Multi-Tier Application', 'تحويل تطبيق multi-tier لـ containers بـ Docker و Docker Compose.'),
        6 => $lecture('Deploying a Multi-Tier Web Application on Kubernetes', 'نشر التطبيق على Kubernetes بـ manifests كاملة و kubectl.'),
        7 => $lecture('Terraform AWS Workshop: Building a Secure, Scalable Multi-Tier Infrastructure', 'VPC و ALB و Auto Scaling و RDS و DynamoDB و IAM بالكود عن طريق Terraform.'),
        8 => $lecture('End-to-End Delivery Pipelines: Jenkins, GitHub Actions & ArgoCD', 'Pipelines كاملة من الـ commit لحد Kubernetes بـ Jenkins و GitHub Actions و ArgoCD.'),
        9 => $lecture('Building and Managing Microservices with OpenShift Service Mesh', 'Microservices على OpenShift مع Service Mesh و Kiali و Jaeger و Prometheus و Grafana.'),

        10 => $recorded('Automated Provisioning of a Multi-Tier Java On-Premises Web App via Shell Scripting', 'أتمتة بناء التطبيق كله بـ Bash scripts بدل الخطوات اليدوية.'),
        11 => $recorded('Proactive Infrastructure Monitoring with Zabbix', 'Zabbix Server و Agents لمراقبة Nginx و RabbitMQ و Memcached و الـ app servers.'),
        12 => $recorded('Cloud Migration of a Multi-Tier Java Application Using AWS EC2 and Route 53', 'ترحيل التطبيق من on-premises لـ AWS بـ VPC و EC2 و Route 53 و Security Groups.'),
        13 => $recorded('Enterprise Ansible Automation Platform: AWX Deployment on Kubernetes', 'تشغيل AWX على Kubernetes بـ AWX Operator وإدارة سيرفرات AWS EC2.'),
        14 => $recorded('Cloud-Native Kubernetes Infrastructure Orchestration with AWX and Helm Telemetry Stack', 'Cluster بـ kubeadm و Calico عن طريق AWX، ومراقبة بـ kube-prometheus-stack و Helm.'),
        15 => $recorded('Automated AWS PaaS/IaaS Multi-Tier Infrastructure Deployment via Terraform', 'EC2 و ALB و RDS و ElastiCache و Amazon MQ بـ Terraform.'),
        16 => $recorded('Enterprise Automated Build & Containerization Pipeline using Jenkins & GitHub Actions', 'Build و containerization تلقائي ورفع على Docker Hub بـ Jenkins و GitHub Actions.'),
        17 => $recorded('GitOps-Driven Continuous Deployment for Microservices using ArgoCD & Kubernetes', 'GitOps كامل بـ ArgoCD على cluster مبني بـ kubeadm.'),

        18 => $case('End-to-End Enterprise AWS Environment Provisioning using Terraform and Ansible', 'بيئة AWS كاملة بـ Terraform و configuration بـ Ansible و AWS SSM.'),
        19 => $case('Enterprise Docker Infrastructure Security, Vulnerability Scanning & Isolation', 'تأمين Docker وعزل الـ containers وفحص الثغرات بـ Trivy.'),
        20 => $case('Enterprise Google Kubernetes Engine (GKE) Application Orchestration & Monitoring', 'نشر ومراقبة التطبيقات على GKE بـ Helm و Cloud Logging و Cloud Monitoring.'),
        21 => $case('Securing Kubernetes Workloads via Kyverno Policy Enforcement & Observability', 'Policies إجبارية على الـ workloads بـ Kyverno ومتابعتها بـ Policy Reporter.'),
        22 => $case('Enterprise Kubernetes Disaster Recovery: Cluster Backup and Restoration via Velero & AWS S3', 'Backup و Restore لـ EKS بـ Velero و S3 و EBS CSI Driver.'),
        23 => $case('Enterprise DevSecOps Secrets Management with HashiCorp Vault and Kubernetes', 'إدارة الـ secrets بـ Vault و Vault Agent Injector جوه Kubernetes.'),
        24 => $case('Enterprise Kubernetes Service Mesh Architecture with Istio and AWS EKS', 'Istio على EKS: traffic management و zero-trust policies و Kiali و Jaeger.'),
        25 => $case('Secure Enterprise Software Delivery Pipeline using Jenkins, SonarQube & Nexus', 'Pipeline DevSecOps: SonarQube quality gates و Trivy و Nexus و deploy على EC2 مع rollback تلقائي.'),
    ],

    'stages' => [
        ['On-Premises Foundations', 'building', 'تبني تطبيق Java multi-tier على VMs بإيدك، وبعدين تأتمت تجهيزه كله بـ Bash.', [1, 10, 18]],
        ['Infrastructure Monitoring', 'chart', 'تراقب البنية كلها بـ Nagios و Zabbix وتعرف المشكلة قبل ما اليوزر يحس بيها.', [2, 11, 19]],
        ['Cloud Deployment & Migration', 'cloud', 'تنشر تطبيق على AWS وتنقل نفس التطبيق من الـ on-premises للـ Cloud.', [3, 12, 20]],
        ['Automation with Ansible AWX', 'infinity', 'تدير السيرفرات كلها من مكان واحد بـ Ansible و AWX.', [4, 13, 21]],
        ['Containers & Build Pipelines', 'container', 'تحوّل التطبيق لـ containers وتبنيه أوتوماتيك بـ Jenkins و GitHub Actions.', [5, 16, 22]],
        ['Kubernetes Orchestration', 'wheel', 'تشغّل التطبيق على Kubernetes وتراقب الـ cluster بـ Prometheus و Grafana.', [6, 14, 23]],
        ['Infrastructure as Code with Terraform', 'layers', 'تبني بنية AWS كاملة بالكود عن طريق Terraform.', [7, 15, 24]],
        ['CI/CD, GitOps & Service Mesh', 'pipeline', 'Pipelines كاملة من الـ commit للـ production، مع GitOps و Service Mesh على OpenShift.', [8, 9, 17, 25]],
    ],
];
