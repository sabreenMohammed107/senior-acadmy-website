/* Senior Academy site data. Items marked sample:true are placeholders to replace with real content. */
window.SD = {
  clients: [
    { src: 'assets/clients/orange.png', name: 'Orange' },
    { src: 'assets/clients/raya.webp', name: 'Raya Data Center' },
    { src: 'assets/clients/natgas.jpg', name: 'NATGAS' },
    { src: 'assets/clients/efe.jpg', name: 'EFE Egypt' },
    { src: 'assets/clients/souhoola.jpg', name: 'Souhoola' },
    { src: 'assets/clients/direct.jpg', name: 'Direct' },
    { src: 'assets/clients/global-brands.jpg', name: 'Global Brands Group' },
    { src: 'assets/clients/gts.png', name: 'GTS' },
    { src: 'assets/clients/innovation.png', name: 'Innovation Egypt' },
    { src: 'assets/clients/gis.jpg', name: 'Global Integrated Systems' },
    { src: 'assets/clients/ncmp.png', name: 'NCMP' },
    { src: 'assets/clients/client-red.jpg', name: 'Client' }
  ],

  cats: { all: 'كل المسارات', cloud: 'Cloud', containers: 'Containers', iac: 'IaC & Automation', cicd: 'CI/CD & DevSecOps', foundation: 'Foundations' },

  courses: [
    { id: 'devops-diploma', cat: 'cicd', icon: 'infinity', title: 'دبلومة DevOps Engineering', en: 'DevOps Engineering Diploma', level: 'من الصفر للاحتراف', weeks: 20, hours: 160, mode: 'Online + Onsite', days: 'السبت والثلاثاء', time: '7:00 – 10:00 م', starts: ['2026-12-12', '2027-01-16'], seats: 6, flagship: true,
      desc: 'المسار الكامل: Linux، Git، Docker، Kubernetes، Terraform، CI/CD، AWS والمراقبة، وبتخلّص بمشروع تخرج حقيقي على cluster شغال.',
      tools: ['Linux', 'Git', 'Docker', 'Kubernetes', 'Terraform', 'Ansible', 'GitHub Actions', 'Jenkins', 'AWS', 'Prometheus', 'Grafana', 'ArgoCD'],
      modules: [
        ['Linux & Bash', 'File system، permissions، processes، systemd، networking، كتابة scripts بتعمل automation.'],
        ['Git & GitHub flow', 'Branching strategies، pull requests، code review، semantic versioning.'],
        ['Docker', 'Images، multi-stage builds، volumes، networks، Docker Compose، تقليل حجم الـ image.'],
        ['CI/CD', 'GitHub Actions و Jenkins: build، test، scan، push للـ registry و deploy تلقائي.'],
        ['Kubernetes', 'Pods، Deployments، Services، Ingress، ConfigMaps، Secrets، HPA و Helm charts.'],
        ['Terraform & Ansible', 'بناء VPC و EKS بالكود، remote state، modules، و configuration management.'],
        ['AWS Core', 'IAM، EC2، S3، RDS، ALB، CloudWatch، وتصميم بنية high availability.'],
        ['Observability & GitOps', 'Prometheus، Grafana، Loki، alerting، و ArgoCD للـ GitOps.']
      ],
      project: 'منصة e-commerce بـ microservices: pipeline كامل من الـ commit لحد EKS، بـ GitOps ومراقبة وتنبيهات.', cert: 'تجهيز لـ CKA و AWS SAA' },
    { id: 'linux', cat: 'foundation', icon: 'terminal', title: 'Linux & Bash للـ DevOps', en: 'Linux Administration & Bash', level: 'مبتدئ', weeks: 5, hours: 30, mode: 'Online', days: 'الأحد والأربعاء', time: '7:30 – 10:30 م', starts: ['2026-12-13', '2027-01-10'], seats: 11,
      desc: 'أساس أي مهندس DevOps: هتتعامل مع السيرفر من الـ terminal بثقة وتكتب scripts بتوفّر ساعات شغل.',
      tools: ['Ubuntu', 'RHEL', 'Bash', 'systemd', 'SSH', 'cron'],
      modules: [['Filesystem & permissions', 'الهيكل، المستخدمين والجروبات، chmod و ACL.'], ['Processes & services', 'ps، top، systemctl، journalctl.'], ['Networking', 'ip، ss، dig، curl، firewalls.'], ['Bash scripting', 'متغيرات، شروط، loops، functions، وأتمتة مهام حقيقية.']],
      project: 'Script بيعمل backup و rotation للـ logs وبيبعت تقرير يومي.', cert: 'تجهيز لـ RHCSA' },
    { id: 'docker', cat: 'containers', icon: 'container', title: 'Docker & Containers', en: 'Docker in Production', level: 'مبتدئ – متوسط', weeks: 4, hours: 24, mode: 'Online', days: 'الاثنين والخميس', time: '7:00 – 10:00 م', starts: ['2026-12-14', '2027-01-04'], seats: 9,
      desc: 'من أول container لحد images صغيرة وآمنة جاهزة للـ production.',
      tools: ['Docker', 'Compose', 'Trivy', 'Harbor'],
      modules: [['Container basics', 'Images، layers، run، exec.'], ['Dockerfile best practices', 'Multi-stage، caching، non-root users.'], ['Networking & storage', 'Bridge، overlay، volumes.'], ['Compose & security', 'تشغيل stack كامل وفحص الثغرات بـ Trivy.']],
      project: 'تحويل تطبيق 3-tier لـ containers وتشغيله بـ Compose.', cert: 'تجهيز لـ DCA' },
    { id: 'kubernetes', cat: 'containers', icon: 'wheel', title: 'Kubernetes CKA', en: 'Certified Kubernetes Administrator', level: 'متوسط – متقدم', weeks: 7, hours: 42, mode: 'Online + Onsite', days: 'السبت والثلاثاء', time: '7:00 – 10:00 م', starts: ['2026-12-19', '2027-02-06'], seats: 4,
      desc: 'هتبني cluster بإيدك، تشغّله، تأمّنه وتصلّحه وقت الأعطال، وتدخل امتحان CKA وانت جاهز.',
      tools: ['kubeadm', 'kubectl', 'Helm', 'Calico', 'etcd', 'Ingress-NGINX'],
      modules: [['Cluster architecture', 'Control plane، etcd، kubelet، و kubeadm install.'], ['Workloads & scheduling', 'Deployments، DaemonSets، taints، affinity.'], ['Networking & storage', 'Services، Ingress، CNI، PV و PVC.'], ['Security & troubleshooting', 'RBAC، NetworkPolicies، backup لـ etcd وتحليل الأعطال.']],
      project: 'Cluster من 3 nodes عليه تطبيق بـ Ingress و TLS و autoscaling.', cert: 'CKA' },
    { id: 'terraform', cat: 'iac', icon: 'layers', title: 'Terraform & IaC', en: 'Infrastructure as Code with Terraform', level: 'متوسط', weeks: 4, hours: 24, mode: 'Online', days: 'الأحد والأربعاء', time: '7:30 – 10:30 م', starts: ['2026-12-20'], seats: 8,
      desc: 'ابني البنية التحتية كلها بالكود، وراجعها في pull request زي أي كود.',
      tools: ['Terraform', 'Terragrunt', 'AWS', 'tflint', 'Atlantis'],
      modules: [['HCL basics', 'Providers، resources، variables، outputs.'], ['State', 'Remote state على S3، locking، import.'], ['Modules', 'كتابة modules قابلة لإعادة الاستخدام.'], ['IaC workflow', 'plan في الـ PR و apply من الـ pipeline.']],
      project: 'VPC و EKS و RDS بالكامل بـ Terraform modules.', cert: 'تجهيز لـ Terraform Associate' },
    { id: 'aws', cat: 'cloud', icon: 'cloud', title: 'AWS Solutions Architect', en: 'AWS Solutions Architect – Associate', level: 'متوسط', weeks: 6, hours: 36, mode: 'Online', days: 'الجمعة', time: '12:00 – 6:00 م', starts: ['2026-12-18', '2027-01-15'], seats: 10,
      desc: 'صمّم بنية سحابية آمنة وموفرة وقابلة للتوسع، مع labs على حسابات AWS حقيقية.',
      tools: ['EC2', 'VPC', 'S3', 'RDS', 'IAM', 'Lambda', 'CloudFront', 'Route 53'],
      modules: [['IAM & security', 'Policies، roles، أقل صلاحيات ممكنة.'], ['Networking', 'VPC، subnets، NAT، peering.'], ['Compute & storage', 'EC2، Auto Scaling، S3، EBS.'], ['Architecture', 'High availability، تكلفة، و Well-Architected.']],
      project: 'تطبيق web موزع على أكثر من AZ بـ ALB و Auto Scaling و RDS Multi-AZ.', cert: 'AWS SAA-C03' },
    { id: 'azure', cat: 'cloud', icon: 'cloud', title: 'Azure Admin & DevOps', en: 'Azure AZ-104 / AZ-400', level: 'متوسط', weeks: 6, hours: 36, mode: 'Online', days: 'الاثنين والخميس', time: '7:00 – 10:00 م', starts: ['2027-01-04'], seats: 12,
      desc: 'إدارة Azure و Azure DevOps Pipelines لفرق شغالة على Microsoft stack.',
      tools: ['Azure', 'Entra ID', 'AKS', 'Azure DevOps', 'Bicep'],
      modules: [['Identity & governance', 'Entra ID، RBAC، policies.'], ['Compute & networking', 'VMs، VNets، Load Balancer.'], ['AKS', 'تشغيل Kubernetes على Azure.'], ['Azure DevOps', 'Repos، Pipelines، Boards.']],
      project: 'Pipeline على Azure DevOps بيعمل deploy لـ AKS.', cert: 'AZ-104 و AZ-400' },
    { id: 'cicd', cat: 'cicd', icon: 'pipeline', title: 'CI/CD Pipelines', en: 'GitHub Actions, GitLab CI & Jenkins', level: 'متوسط', weeks: 4, hours: 24, mode: 'Online', days: 'الأحد والأربعاء', time: '7:30 – 10:30 م', starts: ['2027-01-17'], seats: 10,
      desc: 'كل commit يتبني ويتختبر ويتنشر لوحده، بأمان ومن غير ما حد يلمس السيرفر.',
      tools: ['GitHub Actions', 'GitLab CI', 'Jenkins', 'SonarQube', 'ArgoCD'],
      modules: [['Pipeline design', 'Stages، artifacts، caching.'], ['Testing & quality', 'Unit tests، SonarQube، quality gates.'], ['Release strategies', 'Blue/green، canary، rollback.'], ['GitOps', 'ArgoCD و sync من Git.']],
      project: 'Pipeline كامل لـ microservice مع canary deploy.', cert: 'GitHub Actions cert' },
    { id: 'observability', cat: 'cicd', icon: 'chart', title: 'Monitoring & Observability', en: 'Prometheus, Grafana & ELK', level: 'متوسط', weeks: 3, hours: 18, mode: 'Online', days: 'الاثنين والخميس', time: '7:00 – 10:00 م', starts: ['2027-01-18'], seats: 14,
      desc: 'اعرف المشكلة قبل ما العميل يعرفها: metrics، logs، traces وتنبيهات مظبوطة.',
      tools: ['Prometheus', 'Grafana', 'Loki', 'ELK', 'OpenTelemetry'],
      modules: [['Metrics', 'Prometheus، PromQL، exporters.'], ['Dashboards', 'Grafana و SLO dashboards.'], ['Logs & traces', 'Loki، ELK، OpenTelemetry.'], ['Alerting & on-call', 'Alertmanager و runbooks.']],
      project: 'Stack مراقبة كامل لـ cluster مع SLO للـ API.', cert: 'تجهيز لـ PCA' },
    { id: 'devsecops', cat: 'cicd', icon: 'shield', title: 'DevSecOps', en: 'Security in the Pipeline', level: 'متقدم', weeks: 4, hours: 24, mode: 'Online', days: 'الجمعة', time: '12:00 – 6:00 م', starts: ['2027-01-29'], seats: 9,
      desc: 'دخّل الأمان في كل مرحلة: من الكود للـ container للـ cluster.',
      tools: ['Trivy', 'Snyk', 'OWASP ZAP', 'Vault', 'Kyverno'],
      modules: [['Shift left', 'SAST و secret scanning.'], ['Supply chain', 'SBOM و image signing.'], ['Secrets', 'HashiCorp Vault.'], ['Policy as code', 'Kyverno و OPA.']],
      project: 'تأمين pipeline كامل بـ gates للثغرات والـ secrets.', cert: 'تجهيز لـ CKS' }
  ],

  /* stories, hireCos and testimonials are filled from assets/proof.js (built from content/*.csv
     by tools/build_proof.py). Only real, verifiable entries; no samples. */
  stories: [],
  hireCos: [],
  testimonials: [],

  why: [
    ['flask', 'Labs على بنية حقيقية', 'كل طالب ليه بيئة سحابية خاصة بيه يجرّب ويكسر ويصلّح.'],
    ['users', 'مدربين شغالين في المجال', 'بيشرحوا اللي بيعملوه في الشغل كل يوم، مش من الكتب.'],
    ['rocket', 'مشروع تخرج production-grade', 'Pipeline كامل من الكود لحد cluster شغال تعرضه في الإنترفيو.'],
    ['award', 'تجهيز للشهادات الدولية', 'CKA و AWS و Azure و Terraform بامتحانات تجريبية.'],
    ['briefcase', 'دعم التوظيف', 'CV review و LinkedIn و mock interviews وترشيح للشركات.'],
    ['map', 'Roadmap واضح', 'عارف انت فين ورايح فين، أسبوع بأسبوع.'],
    ['group', 'مجموعات صغيرة', 'عدد محدود في كل دفعة عشان كل سؤال ياخد حقه.'],
    ['refresh', 'متابعة بعد الكورس', 'Community ومراجعات مفتوحة حتى بعد ما تخلص.'],
    ['play', 'تسجيل كل المحاضرات', 'ترجع لأي محاضرة وقت ما تحب.'],
    ['building', 'تدريب للشركات', 'برامج مخصصة لفرق الـ IT حسب الـ stack بتاعهم.'],
    ['card', 'تقسيط ومنح', 'خطط دفع مرنة ومنح للمتفوقين.'],
    ['globe', 'أونلاين وحضوري', 'اختار اللي يناسبك من أي مكان.']
  ],

  // فيديو الكورسات في صفحة الوظايف: حط هنا لينك يوتيوب أو ملف mp4، ولو فاضي بيظهر عرض صور الكورسات
  promoVideo: '',

  videos: [
    { title: 'إزاي تبدأ في DevOps سنة 2027', dur: '18:42', icon: 'infinity', kind: 'Roadmap' },
    { title: 'Kubernetes في 20 دقيقة', dur: '21:05', icon: 'wheel', kind: 'Workshop' },
    { title: 'مشروع تخرج: GitOps على EKS', dur: '12:30', icon: 'rocket', kind: 'Graduation' },
    { title: 'Terraform: أول VPC بالكود', dur: '15:12', icon: 'layers', kind: 'Tutorial' },
    { title: 'Mock interview: DevOps Engineer', dur: '34:10', icon: 'briefcase', kind: 'Career' },
    { title: 'يوم في حياة SRE', dur: '09:48', icon: 'chart', kind: 'Talk' }
  ],

  // مكتبة الفيديوهات التقنية في صفحة التقنية: حط في url لينك يوتيوب أو ملف mp4، ولو فاضي بيظهر مكان الفيديو بس
  techVideos: [
    { topic: 'Linux', level: 'مبتدئ', dur: '14:20', icon: 'terminal', url: '', title: 'Linux File System: كل فولدر بيعمل إيه', desc: 'من / لحد /proc و /var/log، وإزاي تعرف مكان أي حاجة على السيرفر.' },
    { topic: 'Linux', level: 'متوسط', dur: '22:05', icon: 'terminal', url: '', title: 'Permissions و SELinux من غير وجع دماغ', desc: 'chmod و chown و ACLs، وليه SELinux بيمنع السيرفس بتاعتك وإزاي تحلها صح.' },
    { topic: 'Docker', level: 'مبتدئ', dur: '18:40', icon: 'container', url: '', title: 'Docker من الصفر: image و container و volume', desc: 'أول Dockerfile، الفرق بين image و container، وإزاي الداتا متضيعش.' },
    { topic: 'Docker', level: 'متوسط', dur: '16:12', icon: 'container', url: '', title: 'Multi-stage builds: صغّر الـ image لـ 60MB', desc: 'نفس الأبليكيشن بحجم أصغر 20 مرة، وأسرع في الـ pull والـ deploy.' },
    { topic: 'Kubernetes', level: 'مبتدئ', dur: '24:30', icon: 'wheel', url: '', title: 'Pods و Deployments و Services في مثال واحد', desc: 'نرفع أبليكيشن على Kubernetes خطوة بخطوة ونفهم كل object بيعمل إيه.' },
    { topic: 'Kubernetes', level: 'متقدم', dur: '19:55', icon: 'wheel', url: '', title: 'Debugging CrashLoopBackOff خطوة بخطوة', desc: 'describe و logs --previous و events: الطريقة اللي بنحل بيها المشكلة دي في الشغل.' },
    { topic: 'AWS', level: 'مبتدئ', dur: '20:10', icon: 'cloud', url: '', title: 'أول VPC على AWS: subnets و route tables و NAT', desc: 'نبني network كاملة public و private ونفهم الترافيك ماشي إزاي.' },
    { topic: 'AWS', level: 'متوسط', dur: '17:45', icon: 'cloud', url: '', title: 'IAM Roles و Policies: مين يقدر يعمل إيه', desc: 'least privilege عملي، والفرق بين user و role و policy.' },
    { topic: 'CI/CD', level: 'متوسط', dur: '21:30', icon: 'pipeline', url: '', title: 'Jenkins Pipeline كامل: build و test و deploy', desc: 'Jenkinsfile من الأول للآخر بيبني image ويرفعها ويعمل deploy.' },
    { topic: 'CI/CD', level: 'متوسط', dur: '15:05', icon: 'branch', url: '', title: 'GitOps بـ ArgoCD على Kubernetes', desc: 'الـ Git هو مصدر الحقيقة: أي تغيير في الريبو بيتطبق على الكلاستر لوحده.' },
    { topic: 'Terraform', level: 'مبتدئ', dur: '15:12', icon: 'layers', url: '', title: 'Terraform: state و modules وأول infra بالكود', desc: 'plan و apply، والـ state بيتخزن فين، وإمتى تقسم الكود لـ modules.' },
    { topic: 'Monitoring', level: 'متوسط', dur: '18:25', icon: 'chart', url: '', title: 'Prometheus و Grafana: أول dashboard', desc: 'نجمع metrics من الأبليكيشن ونعمل dashboard و alert حقيقي.' },
    { topic: 'DevSecOps', level: 'متقدم', dur: '13:40', icon: 'shield', url: '', title: 'Trivy و SonarQube جوه الـ pipeline', desc: 'نوقف الـ deploy لو فيه ثغرة HIGH أو الكود معداش الـ Quality Gate.' }
  ],

  galCats: { graduation: 'حفلات التخرج', corporate: 'تدريب الشركات', events: 'فعاليات ومحاضرات', mentoring: 'مع الطلاب', projects: 'مشاريع التخرج', grants: 'المنح' },
  gallery: [
    { cat: 'graduation', img: 'assets/photos/grad-1.jpg', title: 'حفل تخرج دفعة DevOps', sub: 'تسليم الشهادات' },
    { cat: 'graduation', img: 'assets/photos/grad-2.jpg', title: 'دفعة جديدة من المهندسين', sub: 'Senior Academy' },
    { cat: 'graduation', img: 'assets/photos/grad-5.jpg', title: 'تكريم المتميزين', sub: 'مع م. جمال محمد' },
    { cat: 'graduation', img: 'assets/photos/grad-3.jpg', title: 'صورة الدفعة', sub: 'يوم التخرج' },
    { cat: 'graduation', img: 'assets/photos/grad-7.jpg', title: 'شهادة إتمام المسار', sub: 'Cloud & DevOps' },
    { cat: 'graduation', img: 'assets/photos/grad-4.jpg', title: 'فرحة التخرج', sub: 'دفعة كاملة' },
    { cat: 'graduation', img: 'assets/photos/grad-9.jpg', title: 'أول شهادة في المسار', sub: 'Senior Academy' },
    { cat: 'graduation', img: 'assets/photos/grad-10.jpg', title: 'خريجين بالشهادات', sub: 'حفل التخرج' },
    { cat: 'corporate', img: 'assets/photos/efe-1.jpg', title: 'برنامج EFE Egypt 2026', sub: 'تدريب الشركات' },
    { cat: 'corporate', img: 'assets/photos/efe-4.jpg', title: 'قاعة التدريب كاملة', sub: 'EFE 2026' },
    { cat: 'corporate', img: 'assets/photos/efe-6.jpg', title: 'Hands-on lab', sub: 'EFE 2026' },
    { cat: 'corporate', img: 'assets/photos/efe-8.jpg', title: 'تطبيق عملي على الأجهزة', sub: 'EFE 2026' },
    { cat: 'corporate', img: 'assets/photos/efe-9.jpg', title: 'جلسة mentoring فردية', sub: 'EFE 2026' },
    { cat: 'corporate', img: 'assets/photos/efe-2.jpg', title: 'ورشة عمل جماعية', sub: 'EFE 2026' },
    { cat: 'events', img: 'assets/photos/gamal-linux-talk.jpg', title: 'محاضرة: What is Linux?', sub: 'م. جمال محمد' },
    { cat: 'events', img: 'assets/photos/gamal-speaking.jpg', title: 'محاضرة عامة', sub: 'م. جمال محمد' },
    { cat: 'events', img: 'assets/photos/gamal-ieee.jpg', title: 'IEEE Embedded World', sub: 'متحدث' },
    { cat: 'events', img: 'assets/photos/gamal-redhat.jpg', title: 'Red Hat Global Learning Services', sub: 'م. جمال محمد' },
    { cat: 'mentoring', img: 'assets/photos/mentor-4.jpg', title: 'جلسة مع الطلاب', sub: '2026' },
    { cat: 'mentoring', img: 'assets/photos/mentor-5.jpg', title: 'بعد المحاضرة', sub: '2026' },
    { cat: 'mentoring', img: 'assets/photos/mentor-1.jpg', title: 'مع أحد المتدربين', sub: '2026' },
    { cat: 'mentoring', img: 'assets/photos/gamal-team.jpg', title: 'مع الطلاب في القاعة', sub: 'Senior Academy' },
    { cat: 'projects', title: 'GitOps Platform على EKS', sub: 'دفعة DevOps', icon: 'wheel' },
    { cat: 'projects', title: 'Pipeline لـ Microservices بـ Jenkins', sub: 'دفعة DevOps', icon: 'pipeline' },
    { cat: 'projects', title: 'Multi-region على AWS بـ Terraform', sub: 'دفعة Cloud', icon: 'layers' },
    { cat: 'projects', title: 'Observability stack كامل', sub: 'دفعة SRE', icon: 'chart' },
    { cat: 'grants', title: 'منحة خريجي الحاسبات', sub: 'منح كاملة وجزئية', icon: 'award' },
    { cat: 'grants', title: 'منحة المرأة في التكنولوجيا', sub: 'بالشراكة مع جهات داعمة', icon: 'group' },
    { cat: 'grants', title: 'منحة تحويل المسار', sub: 'لغير المتخصصين', icon: 'refresh' }
  ],

  trainers: [
    { name: 'م. جمال محمد', role: 'Lead Cloud DevOps Instructor', tags: ['Linux', 'Red Hat', 'Kubernetes', 'AWS'], img: 'assets/photos/gamal-portrait.jpg' },
    { name: 'م. أحمد', role: 'Senior SRE', tags: ['Observability', 'Linux'] },
    { name: 'م. مريم', role: 'Cloud Architect', tags: ['Azure', 'AWS'] },
    { name: 'م. خالد', role: 'Platform Engineer', tags: ['Kubernetes', 'GitOps'] },
    { name: 'م. هبة', role: 'DevSecOps Engineer', tags: ['Security', 'CI/CD'] },
    { name: 'م. يوسف', role: 'Automation Engineer', tags: ['Ansible', 'Python'] }
  ],

  articles: [
    { slug: 'devops-roadmap-2027', tag: 'Career', mins: 7, date: '2026-11-24', title: 'Roadmap الـ DevOps في 2027: تبدأ بإيه وتسيب إيه', icon: 'map',
      excerpt: 'مش محتاج تتعلم 40 أداة. ده الترتيب اللي بننصح بيه طلابنا، وليه.',
      body: ['أكبر غلطة بنشوفها إن الناس تبدأ بـ Kubernetes. Kubernetes بيقف على Linux والـ networking والـ containers، ولو الأساس ده مش ثابت كل حاجة فوقه هتبقى حفظ.', 'الترتيب المقترح: Linux و Bash، بعدين Git، بعدين Docker، بعدين CI/CD بأداة واحدة، بعدين Cloud provider واحد كويس، بعدين Kubernetes و Terraform، وفي الآخر المراقبة والـ GitOps.', 'خلي عندك مشروع واحد بيكبر معاك في كل مرحلة: تطبيق بسيط تعمله container، بعدين pipeline، بعدين تنشره على cloud، بعدين على cluster. ده اللي هيتكلم عنك في الإنترفيو.'] },
    { slug: 'docker-image-size', tag: 'Docker', mins: 5, date: '2026-11-17', title: 'صغّر الـ Docker image بتاعك من 1.2GB لـ 60MB', icon: 'container',
      excerpt: 'Multi-stage builds و base images صغيرة وترتيب الـ layers، بمثال عملي.',
      code: 'FROM golang:1.23 AS build\nWORKDIR /src\nCOPY go.* ./\nRUN go mod download\nCOPY . .\nRUN CGO_ENABLED=0 go build -o /app\n\nFROM gcr.io/distroless/static\nCOPY --from=build /app /app\nUSER nonroot\nENTRYPOINT ["/app"]',
      body: ['الـ image الكبيرة معناها pull أبطأ و scale أبطأ وثغرات أكتر. الحل الأول هو multi-stage build: بتبني في stage فيها كل أدوات الـ build، وبتنقل الناتج بس للـ stage الأخيرة.', 'رتّب الـ layers من الأقل تغييرًا للأكتر: انسخ ملفات الـ dependencies الأول ونزّلها، وبعدين انسخ الكود. كده الـ cache يفضل شغال.', 'وفي الآخر شغّل الـ container بـ user مش root، وافحص الـ image بـ Trivy في الـ pipeline.'] },
    { slug: 'k8s-probes', tag: 'Kubernetes', mins: 6, date: '2026-11-09', title: 'Liveness ولا Readiness؟ الفرق اللي بيوقع production', icon: 'wheel',
      excerpt: 'Probe غلط ممكن يعمل restart loop للتطبيق كله وقت الضغط.',
      body: ['الـ readiness probe بيقول للـ Service: ابعت traffic للـ pod ده ولا لأ. الـ liveness probe بيقول للـ kubelet: الـ container ده عايش ولا محتاج restart.', 'لو خليت الـ liveness يعتمد على الداتابيز، أول ما الداتابيز تبطأ كل الـ pods هتعمل restart مع بعض، والمشكلة هتكبر بدل ما تصغر.', 'القاعدة: liveness يفحص الـ process نفسه بس، و readiness يفحص إنه جاهز يخدم فعلًا. واستخدم startupProbe للتطبيقات البطيئة في البداية.'] },
    { slug: 'terraform-state', tag: 'Terraform', mins: 4, date: '2026-10-28', title: 'Terraform state: ليه لازم يكون remote ومقفول', icon: 'layers',
      excerpt: 'ملف الـ state هو ذاكرة Terraform. لو ضاع أو اتعدل من اتنين في نفس الوقت، هتتعب.',
      body: ['الـ state على جهازك معناه إن محدش غيرك يقدر يشتغل، ولو الجهاز باظ البنية كلها بقت مجهولة لـ Terraform.', 'حطه في S3 مع versioning، واستخدم locking عشان مفيش اتنين يعملوا apply في نفس اللحظة.', 'وماتحطش secrets في الـ state لو تقدر، ولو اضطريت شفّر الـ bucket وحدد مين يقدر يقراه.'] },
    { slug: 'sre-slo', tag: 'SRE', mins: 6, date: '2026-10-15', title: 'SLO بلغة بسيطة: إمتى نوقف الـ features ونصلّح', icon: 'chart',
      excerpt: 'Error budget بيحوّل النقاش من "مين غلطان" لـ "عندنا قد إيه رصيد".',
      body: ['الـ SLO هدف قابل للقياس، زي إن 99.9% من الطلبات ترجع في أقل من 300ms خلال 30 يوم.', 'الـ 0.1% الباقية هي الـ error budget. لو الفريق صرفها بدري، الأولوية تروح للاستقرار قبل أي feature جديدة.', 'ابدأ بـ SLO واحد لأهم رحلة للمستخدم، واعرضه على dashboard الكل شايفه.'] },
    { slug: 'github-actions-oidc', tag: 'CI/CD', mins: 5, date: '2026-10-02', title: 'وقّف تخزين AWS keys في GitHub: استخدم OIDC', icon: 'shield',
      excerpt: 'صلاحيات مؤقتة لكل run بدل مفاتيح دايمة ممكن تتسرب.',
      body: ['المفاتيح الدايمة في الـ secrets لو اتسربت بتفضل شغالة لحد ما حد يلاحظ.', 'مع OIDC، الـ workflow بياخد token مؤقت من GitHub، و AWS بيبدله بـ role صلاحيته محددة وبتنتهي بعد دقايق.', 'حدد الـ trust policy على الـ repo والـ branch بالظبط، عشان أي repo تاني مايقدرش ياخد نفس الـ role.'] }
  ],

  /* Tech job posts. Each post: id (used in the link jobs.html#id), role (one of jobRoles),
     title, co, city, mode, level, type, date (publish date YYYY-MM-DD), excerpt, body (paragraphs),
     reqs (requirements), tags, img (optional photo path, e.g. 'assets/jobs/x.jpg'; empty = branded cover),
     url (external apply link: the company's page or the original post). */
  jobRoles: [
    { name: 'DevOps Engineer', icon: 'infinity' },
    { name: 'Cloud Engineer', icon: 'cloud' },
    { name: 'SRE Engineer', icon: 'chart' },
    { name: 'Application Support', icon: 'layers' },
    { name: 'IT Support', icon: 'phone' },
    { name: 'Infrastructure Engineer', icon: 'building' },
    { name: 'Security Engineer', icon: 'shield' },
    { name: 'System Administrator', icon: 'terminal' },
    { name: 'System Engineer', icon: 'wheel' }
  ],
  jobs: [
    { id: 'it-support-logistics', role: 'IT Support', title: 'IT Support Specialist', co: 'شركة لوجستيات', city: 'مدينة نصر، القاهرة', mode: 'Onsite', level: 'Entry', type: 'Full-time', date: '2026-12-04',
      excerpt: 'دعم فني لحوالي 200 موظف في المكتب الرئيسي والمخازن: أجهزة، طابعات، شبكة وحسابات.',
      body: ['الشركة بتدوّر على IT Support يكون أول خط دعم للموظفين في المكتب الرئيسي و3 مخازن.', 'الشغل اليومي: تجهيز الأجهزة الجديدة، حل مشاكل الطابعات والشبكة، إدارة حسابات Active Directory و Microsoft 365، وتسجيل كل طلب على نظام التذاكر.', 'فرصة كويسة للي لسه بادئ ومحتاج يشوف بيئة شغل حقيقية ويتدرّج بعدها لـ System Administrator.'],
      reqs: ['خبرة من 0 لسنة في الدعم الفني', 'معرفة بـ Windows 10/11 وأساسيات الشبكات', 'أساسيات Active Directory و Microsoft 365', 'مهارات تواصل كويسة مع الموظفين'],
      tags: ['Windows', 'Active Directory', 'M365', 'Networking'], img: '' },
    { id: 'junior-devops-fintech', role: 'DevOps Engineer', title: 'Junior DevOps Engineer', co: 'شركة Fintech', city: 'القاهرة', mode: 'Hybrid', level: 'Junior', type: 'Full-time', date: '2026-12-03',
      excerpt: 'تبني وتطوّر الـ CI/CD pipelines وتشغّل خدمات الشركة على Docker مع فريق DevOps صغير.',
      body: ['فريق DevOps من 4 مهندسين مسؤول عن نشر تطبيقات الدفع الإلكتروني للشركة.', 'هتشتغل على GitHub Actions لبناء واختبار ونشر الخدمات، وتكتب Dockerfiles و docker-compose للبيئات المختلفة، وتتابع اللوجز والـ alerts مع الفريق.', 'نظام العمل 3 أيام من المكتب ويومين من البيت.'],
      reqs: ['خبرة من 0 لـ 2 سنة', 'Linux كويس جدًا وأساسيات Bash', 'Docker و Git', 'فهم لفكرة الـ CI/CD', 'ميزة: أي خبرة بـ AWS'],
      tags: ['Docker', 'Linux', 'GitHub Actions', 'Git'], img: '' },
    { id: 'linux-sysadmin-hosting', role: 'System Administrator', title: 'Linux System Administrator', co: 'مزود خدمات استضافة', city: 'المعادي، القاهرة', mode: 'Hybrid', level: 'Mid', type: 'Full-time', date: '2026-12-03',
      excerpt: 'إدارة أكثر من 300 سيرفر Linux للعملاء: تحديثات، باك أب، مراقبة وحل مشاكل.',
      body: ['هتكون جزء من فريق التشغيل المسؤول عن سيرفرات العملاء في الداتا سنتر.', 'المهام: تثبيت وتحديث RHEL و Ubuntu، أتمتة الشغل المتكرر بـ Bash و Ansible، إدارة الباك أب، ومتابعة السيرفرات على Zabbix.', 'في شيفت on-call بالتناوب مرة كل 4 أسابيع.'],
      reqs: ['خبرة من 2 لـ 4 سنين في إدارة Linux', 'RHCSA أو ما يعادلها', 'Bash scripting و Ansible', 'معرفة بـ LVM و systemd و SELinux'],
      tags: ['RHEL', 'Ansible', 'Bash', 'Zabbix'], img: '' },
    { id: 'devops-k8s-telecom', role: 'DevOps Engineer', title: 'DevOps Engineer (Kubernetes)', co: 'شركة اتصالات', city: 'القاهرة الجديدة', mode: 'Hybrid', level: 'Mid', type: 'Full-time', date: '2026-12-02',
      excerpt: 'تشغيل وتطوير منصة Kubernetes داخلية بتخدم أكثر من 60 microservice.',
      body: ['الفريق بيدير clusters على OpenShift و Kubernetes بتشغّل خدمات العملاء الأساسية.', 'هتشتغل على GitOps بـ ArgoCD، وتكتب Helm charts، وتحسّن الـ pipelines على GitLab CI، وتشارك في الـ incidents وتحليلها.'],
      reqs: ['خبرة من 3 لـ 5 سنين', 'Kubernetes عملي (CKA ميزة)', 'Helm و ArgoCD', 'GitLab CI أو Jenkins', 'Prometheus و Grafana'],
      tags: ['Kubernetes', 'ArgoCD', 'Helm', 'GitLab CI'], img: '' },
    { id: 'sre-ecommerce', role: 'SRE Engineer', title: 'Site Reliability Engineer', co: 'منصة e-commerce', city: 'Remote', mode: 'Remote', level: 'Senior', type: 'Full-time', date: '2026-12-02',
      excerpt: 'مسؤول عن ثبات المنصة وقت العروض الكبيرة: SLOs، مراقبة، وتقليل الـ incidents.',
      body: ['المنصة بتخدم ملايين الزيارات في الشهر والضغط بيتضاعف في مواسم العروض.', 'هتحدد الـ SLOs مع فرق المنتج، وتبني الـ dashboards والـ alerts، وتقود الـ postmortems، وتكتب أدوات أتمتة بـ Go أو Python.'],
      reqs: ['خبرة 5 سنين أو أكتر', 'Kubernetes على AWS (EKS)', 'Prometheus و Grafana و OpenTelemetry', 'Go أو Python', 'خبرة في إدارة الـ incidents'],
      tags: ['Kubernetes', 'Prometheus', 'Go', 'AWS'], img: '' },
    { id: 'cloud-aws-provider', role: 'Cloud Engineer', title: 'Cloud Engineer (AWS)', co: 'مزود خدمات سحابية', city: 'الشيخ زايد، الجيزة', mode: 'Onsite', level: 'Mid', type: 'Full-time', date: '2026-12-01',
      excerpt: 'تصميم وتنفيذ بيئات AWS للعملاء بالـ Terraform من أول الـ landing zone لحد الـ production.',
      body: ['هتشتغل مع عملاء من قطاعات مختلفة على نقل أنظمتهم للسحابة.', 'المهام: تصميم VPCs والصلاحيات بـ IAM، كتابة Terraform modules، إعداد المراقبة على CloudWatch، ومراجعة التكلفة بشكل دوري.'],
      reqs: ['خبرة من 2 لـ 4 سنين', 'AWS Solutions Architect Associate', 'Terraform', 'Networking كويس (VPC, DNS, VPN)'],
      tags: ['AWS', 'Terraform', 'IAM', 'CloudWatch'], img: '' },
    { id: 'app-support-bank', role: 'Application Support', title: 'Application Support Engineer', co: 'بنك', city: 'وسط البلد، القاهرة', mode: 'Onsite', level: 'Junior', type: 'Full-time', date: '2026-11-30',
      excerpt: 'متابعة تطبيقات البنك الأساسية وحل المشاكل من اللوجز وقواعد البيانات قبل ما توصل للعميل.',
      body: ['هتكون في فريق L2 Support المسؤول عن تطبيقات الـ core banking والموبايل.', 'هتحلل المشاكل من اللوجز، تكتب SQL queries للتحقق من البيانات، وتنسق مع فرق التطوير لحد ما المشكلة تتقفل.', 'نظام شيفتات بالتناوب.'],
      reqs: ['خبرة من 1 لـ 3 سنين', 'SQL كويس (Oracle أو SQL Server)', 'Linux و قراءة اللوجز', 'معرفة بـ ITIL ميزة'],
      tags: ['SQL', 'Linux', 'ITIL', 'Monitoring'], img: '' },
    { id: 'soc-security-insurance', role: 'Security Engineer', title: 'Security Engineer (SOC)', co: 'شركة تأمين', city: 'التجمع الخامس، القاهرة', mode: 'Hybrid', level: 'Mid', type: 'Full-time', date: '2026-11-29',
      excerpt: 'مراقبة الـ alerts على الـ SIEM والتحقيق فيها وتحسين قواعد الرصد.',
      body: ['هتنضم لفريق الـ SOC الداخلي في الشركة.', 'المهام: متابعة الـ alerts على Splunk، التحقيق في الحوادث والرد عليها، كتابة قواعد رصد جديدة، والمشاركة في اختبارات الاختراق الداخلية.'],
      reqs: ['خبرة من 2 لـ 4 سنين في الأمن', 'SIEM (Splunk أو QRadar)', 'فهم قوي للشبكات و Linux و Windows', 'Security+ أو CySA+ ميزة'],
      tags: ['Splunk', 'SIEM', 'Incident Response', 'Networking'], img: '' },
    { id: 'azure-cloud-software-house', role: 'Cloud Engineer', title: 'Azure Cloud Engineer', co: 'بيت خبرة برمجيات', city: 'الإسكندرية', mode: 'Onsite', level: 'Junior', type: 'Full-time', date: '2026-11-28',
      excerpt: 'تشغيل بيئات Azure لمشاريع العملاء: AKS، شبكات، وصلاحيات.',
      body: ['الشركة بتطوّر أنظمة لعملاء في الخليج وأوروبا وبتشغّلها على Azure.', 'هتساعد في إعداد AKS والـ networking، وتكتب Bicep أو Terraform، وتتابع التكلفة والأداء.'],
      reqs: ['خبرة من 1 لـ 2 سنة', 'AZ-104 أو معرفة عملية بـ Azure', 'Docker و أساسيات Kubernetes', 'Linux'],
      tags: ['Azure', 'AKS', 'Bicep', 'Docker'], img: '' },
    { id: 'infra-engineer-medical', role: 'Infrastructure Engineer', title: 'Infrastructure Engineer', co: 'مجموعة طبية', city: 'المهندسين، الجيزة', mode: 'Onsite', level: 'Mid', type: 'Full-time', date: '2026-11-27',
      excerpt: 'إدارة البنية التحتية لـ 5 فروع: سيرفرات، شبكات، Virtualization وباك أب.',
      body: ['المجموعة عندها داتا سنتر صغير و5 فروع مربوطة ببعض.', 'هتدير VMware vSphere، والـ storage، والـ firewalls، وتخطط للـ disaster recovery، وتتابع التوسعات الجديدة.'],
      reqs: ['خبرة من 3 لـ 5 سنين', 'VMware vSphere', 'Networking (CCNA على الأقل)', 'Windows Server و Linux', 'Backup (Veeam ميزة)'],
      tags: ['VMware', 'Cisco', 'Veeam', 'Windows Server'], img: '' },
    { id: 'system-engineer-integrator', role: 'System Engineer', title: 'System Engineer (Windows & VMware)', co: 'شركة حلول تكنولوجية', city: 'القاهرة', mode: 'Onsite', level: 'Mid', type: 'Full-time', date: '2026-11-25',
      excerpt: 'تنفيذ مشاريع بنية تحتية للعملاء: تركيب، ترحيل أنظمة، وتسليم.',
      body: ['الشركة System Integrator بتنفذ مشاريع لعملاء حكوميين وخاصين.', 'هتشتغل على تركيب Windows Server و Active Directory و VMware، وترحيل الأنظمة القديمة، وكتابة وثائق التسليم للعميل.'],
      reqs: ['خبرة من 2 لـ 5 سنين', 'Windows Server و Active Directory', 'VMware أو Hyper-V', 'PowerShell', 'استعداد للتنقل لمواقع العملاء'],
      tags: ['Windows Server', 'VMware', 'PowerShell', 'AD'], img: '' },
    { id: 'junior-sysadmin-factory', role: 'System Administrator', title: 'Junior System Administrator', co: 'شركة تصنيع', city: 'العاشر من رمضان', mode: 'Onsite', level: 'Junior', type: 'Full-time', date: '2026-11-22',
      excerpt: 'إدارة سيرفرات المصنع والشبكة الداخلية مع مدير الـ IT.',
      body: ['هتشتغل مع مدير الـ IT على كل الأنظمة داخل المصنع.', 'المهام: إدارة Windows Server و Active Directory، الشبكة والـ Wi-Fi، الكاميرات، والباك أب اليومي.', 'في مواصلات من القاهرة.'],
      reqs: ['خبرة من 0 لـ 2 سنة', 'Windows Server و Active Directory', 'CCNA أو أساسيات شبكات قوية', 'Linux ميزة'],
      tags: ['Windows Server', 'AD', 'CCNA', 'Backup'], img: '' }
  ].map(j => Object.assign(j, { url: j.url || 'https://www.linkedin.com/jobs/search/?keywords=' + encodeURIComponent(j.title) + '&location=Egypt' }))
};

/* ===================================================================
   Real content 2026 — from the official Senior Academy brochures:
   DevOps Engineer Diploma 2026 · Professional AWS Cloud Engineer ·
   RH294 Ansible (EX294) · OpenShift DO380 (EX380)
   =================================================================== */
(function (SD) {
  const FB = 'https://www.facebook.com/seniorsteps.it';
  SD.contact = {
    mobile: '01090873748', mobileIntl: '+201090873748',
    office: '0222700972', officeIntl: '+20222700972',
    wa: 'https://wa.link/0x8l1u',
    fb: FB, web: 'https://www.seniorsteps.net', webLabel: 'www.seniorsteps.net',
    branch: 'فرع مدينة نصر 1',
    address: '4 شارع محمد توفيق دياب – عباس العقاد – مدينة نصر – الدور الأول – القاهرة',
    map: 'https://www.google.com/maps/search/?api=1&query=' + encodeURIComponent('4 محمد توفيق دياب عباس العقاد مدينة نصر القاهرة'),
    fbPosts: [
      { url: FB + '/posts/pfbid05TwmC5b6E7MPsFvyKSHM9cu9qefcQUJ4zn2tuXdx5kqNiD3s85xidJqc3tAZrJzbl', title: 'منشور Senior Steps الرسمي (1)', sub: 'آراء وتفاعل الطلاب على صفحتنا' },
      { url: FB + '/posts/pfbid02p68gGedAJ7kAm2Jk61dwg6e9TfFi7vFwNsbKRuGdz6AXbAQVSvjaFSnatXcQuYDZl', title: 'منشور Senior Steps الرسمي (2)', sub: 'فيدباك خريجي الدبلومة' }
    ]
  };

  /* full client names as listed in the diploma brochure */
  const full = { 'Orange': 'Orange Egypt Co.', 'Raya Data Center': 'Raya Corp.', 'NATGAS': 'NatGas – National Gas Company', 'Souhoola': 'BM Consumer Finance – Souhoola', 'Direct': 'Direct Viza Co.', 'Global Brands Group': 'Global Brands Co.', 'GTS': 'GTS Information Technology', 'Innovation Egypt': 'Innovation Egypt Co.', 'Global Integrated Systems': 'Integrated Global Information Systems', 'NCMP': 'National Company for Maize Products', 'Client': 'MTS Enterprise' };
  SD.clients.forEach(c => { if (full[c.name]) c.name = full[c.name]; });

  /* success stories and real feedback moved to content/hires.csv and content/feedback.csv */

  /* Eng. Gamal Mohammad */
  SD.gamal = {
    title: 'DevOps and Cloud Talent Advisor · Technology Simplifier',
    years: '+14',
    creds: [
      ['award', 'RHCSA بنسبة 100%', 'أول مصري يحقق الدرجة الكاملة في RHCSA'],
      ['shield', 'RHCE', 'Red Hat Certified Engineer'],
      ['layers', 'VMware', 'معتمد في VMware'],
      ['wheel', 'OpenShift', 'معتمد في Red Hat OpenShift'],
      ['terminal', 'دبلومة Linux 2014', 'من أوائل من أدخلوا دبلومة لينكس في مصر'],
      ['infinity', 'دبلومة DevOps 2020', 'من أوائل من أدخلوا دبلومة الديف أوبس في مصر']
    ]
  };

  /* 13 reasons — DevOps Engineer Diploma brochure */
  SD.why13 = [
    ['users', 'محاضر واحد طوال الرحلة', 'م. جمال محمد (Eng. Gamal Mohammad) بخبرة أكتر من 14 سنة في المجال، بأسلوب شرح موحد من أول يوم لآخر يوم.'],
    ['map', 'تخصص كامل في المجال', 'تركيز الأكاديمية بالكامل على DevOps و Cloud و Data Science.'],
    ['award', 'من أوائل المراكز في مصر', 'أدخلنا دبلومة Linux سنة 2014 ودبلومة DevOps سنة 2020.'],
    ['star', 'أعلى فيدباك', 'مئات رسائل الشكر والتوظيف، و +120 فيدباك موثق على صفحتنا.'],
    ['building', 'ثقة الشركات الكبرى', 'شركات كبرى دربت فرقها معانا، والشهادة موقعة من م. جمال محمد.'],
    ['refresh', 'محتوى عملي ومتطور', 'محتوى بيتحدث باستمرار حسب السوق، بعيد عن التعقيد الأكاديمي.'],
    ['flask', 'نظام تدريب مميز ومتنوع', 'محاضرات ولابات و Case Study (تاسكات) وامتحانات ومشاريع وإنترفيو فاينال وتسجيلات كمان.'],
    ['group', 'Dual Mentorship System', 'دعم كامل طوال فترة الدبلومة: محاضر + Mentor لحل الـ labs والمشاكل.'],
    ['rocket', 'مشاريع حقيقية من سوق العمل', '5 مشاريع Mentor-Led ومشروع Case Study متقدم بأدوات الشركات.'],
    ['book', 'كورسات متخصصة إضافية', 'إمكانية الالتحاق بـ AWS و OpenShift و DevOps Workshop (+25 مشروع) و DevSecOps.'],
    ['globe', 'Community ومرونة كاملة', 'Gamal Mohammad DevOps Community مدى الحياة، وحضور Hybrid أونلاين أو أوفلاين.'],
    ['briefcase', 'دعم التوظيف بعد التخرج', 'مراجعة الـ CV و LinkedIn، Mock Interviews، وترشيح لفرص شغل في الشركات بعد ما تخلص.'],
    ['card', 'تعامل رسمي مع الشركات', 'إصدار فواتير إلكترونية رسمية حتى لو لمتدرب واحد فقط.']
  ];

  /* verified certificate — stage 19 */
  SD.verify = [
    ['award', 'بيانات الشهادة الرسمية', 'شهادة موثقة رقميًا بتوقيع م. جمال محمد و Verification ID فريد للتحقق من صحتها.'],
    ['calendar', 'سجل الحضور والالتزام', 'نسبة الحضور، المشاركة في الجلسات، والالتزام طوال مدة البرنامج.'],
    ['flask', 'الأداء العملي والأكاديمي', 'الـ labs المحلولة، تسليمات المشاريع، ونتايج الامتحانات المباشرة.'],
    ['users', 'تقييم المحاضر النهائي', 'الفيدباك الفني النهائي، التقييم العام، وتقرير الكفاءة من المحاضر.'],
    ['play', 'الإنترفيو التقني المسجل', 'الشركة تقدر تتفرج على الإنترفيو 1-on-1 كامل وتشوف مهارات التواصل والـ troubleshooting.']
  ];

  SD.cats.redhat = 'Red Hat & OpenShift';

  /* ---------- DevOps Engineer Diploma 2026 (flagship) ---------- */
  const dv = SD.courses.find(c => c.id === 'devops-diploma');
  Object.assign(dv, {
    title: 'دبلومة DevOps Engineer 2026', en: 'DevOps Engineer Diploma – 2026', weeks: 21, lectures: 20, hours: null, mode: 'Hybrid (Offline / Online)',
    desc: '19 مرحلة تعليمية في 21 أسبوع: Linux، Bash، Python، Docker، Kubernetes، OpenShift، Ansible، AWS، Monitoring، Git، Terraform، Jenkins و ArgoCD و DevSecOps، مع 6 مشاريع وإنترفيو نهائي وشهادة موثقة.',
    tools: ['Linux', 'Bash', 'Python', 'Git', 'Docker', 'Swarm', 'Kubernetes', 'Helm', 'OpenShift', 'Ansible', 'AWS', 'Boto3', 'Prometheus', 'Grafana', 'Terraform', 'Vagrant', 'Jenkins', 'ArgoCD', 'GitHub Actions', 'Trivy', 'SonarQube', 'Vault', 'Kyverno', 'Velero'],
    project: '5 مشاريع Mentor-Led (Jenkins، Ansible، Prometheus & Grafana، Kubernetes، AWS) + مشروع Case Study متقدم بـ GitHub Actions.',
    cert: 'شهادة موثقة بـ Verification ID موقعة من م. جمال محمد',
    prereq: ['Basic Programming Knowledge', 'Basic Networking Knowledge', 'Basic Linux Knowledge is a Plus'],
    audience: ['System admins', 'Developers', 'Cloud engineers', 'Aspiring DevOps professionals'],
    req: 'يجب أن يكون المتدرب من خلفية IT أو برمجة أو شبكات أو System Admin، أو طالب/خريج حاسبات ومعلومات أو هندسة حاسبات أو اتصالات.',
    included: [[19, 'مرحلة تعليمية', 'Education Stages'], [20, 'محاضرة عملية', 'Lectures + Hands-on'], [20, 'Mentor Lab مباشر', 'Live Mentor-Led Labs'], [16, 'Case Study متقدمة', 'Advanced Case Studies'], [2, 'موضوع مسجل', 'Self-Paced Recorded'], [2, 'امتحان Capstone', 'Mid + Final Exams'], [5, 'مشروع مع Mentor', 'Mentor-Led Projects'], [1, 'مشروع نهائي متقدم', 'Final Case Study']],
    bonuses: ['Final One-to-One Interview مسجل', 'A Verified Certificate بـ Verification ID', 'Bonus: وصول مجاني لكورس "Linux Administration 1" المسجل مع الحجز (قبل بدء الكورس)', 'Lifetime Access لكل المحاضرات والـ Labs والـ Case Studies المسجلة', 'Lifetime Membership في Gamal Mohammad DevOps & Cloud Community'],
    stages: [
      { t: 'DevOps Introduction', w: 'Week 1', ic: 'infinity', lec: ['DevOps Market', 'Why DevOps? / What is DevOps?', 'Agile and DevOps', 'DevOps Lifecycle', 'DevOps Ecosystem & Use Case'] },
      { t: 'Linux Administration', w: 'Weeks 2, 3', ic: 'terminal', lec: ['Linux History & Distributions', 'File System Hierarchy', 'Users / Groups / Permissions', 'Managing Processes & Services', 'Managing Software & Network Config'], hands: ['Install Ubuntu 22.04+ with LVM', 'Users, groups & file ownership', 'Enable/disable & start/stop services', 'Processes, parent/child & signals'], lab: 'Hands-on Linux: Files, Users, Groups & Permissions', cs: 'Task Automation with atd and cron' },
      { t: 'Linux Shell Scripting', w: 'Weeks 4, 5', ic: 'terminal', lec: ['Secure Remote Connection with SSH', 'Shell Scripting Intro', 'Variables, Aliases & Functions', 'Regular Expressions', 'Conditions & Loops'], hands: ['SSH port & key pairs', 'Backup script for configs & DB', 'Function to check HW load', 'Loop script to create users'], lab: 'Deep on Linux & Bash Scripting', cs: 'Firewall Management with Firewalld · User Creation Automation using Expect' },
      { t: 'Python Programming', w: 'Week 6 + Self-Paced', ic: 'branch', lec: ['Variables & Data Types', 'Strings, Lists, Tuples, Sets & Dicts', 'Functions, Conditionals & Loops', 'OOP: Classes, Inheritance, Polymorphism (Recorded)'], hands: ['Fully Order Entry Project (Final OOP project)'], lab: 'Linux Shell Scripting Essentials & Automation', self: true },
      { t: 'Containers with Docker', w: 'Weeks 7, 8, 9', ic: 'container', lec: ['Containers vs Virtualization', 'Docker Architecture & Docker Hub', 'Dockerfile, Images, Networks, Volumes', 'Docker Compose & Docker Swarm'], hands: ['Custom httpd image → Docker Hub', 'Volumes & port exposure', 'WordPress stack with Compose'], lab: 'Docker parts 1, 2: Images, Networking, Flask Deployment', cs: 'Secure Multi-Container Deployment · Container Security, Optimization & Troubleshooting' },
      { t: 'Orchestration: Swarm & Kubernetes', w: 'Weeks 10, 11, 12', ic: 'wheel', lec: ['Kubernetes Architecture vs Swarm', 'Pods, ReplicaSets, Deployments, Namespaces', 'Scaling (Manual/Auto) & Update Strategies', 'Helm, Services, Ingress, Storage, ConfigMaps & Secrets'], hands: ['Minikube & K8s Dashboard', 'Rolling update & rollback', 'Helm chart, NodePort, Ingress, PVC'], lab: 'K8s parts 1, 2: Core Operations, Quotas & Autoscaling', cs: 'HA & Autoscaling · Security, RBAC & Network Isolation' },
      { t: 'Mid-Course Exam', w: 'Week 13', ic: 'award', exam: true, lec: ['Live exam: Linux · Bash Scripting · Python · Docker · Kubernetes'], lab: 'K8s Deployment Strategies & Configuration Management', cs: 'Stateful Apps, Backup & Disaster Recovery with Velero' },
      { t: 'Platform Engineering: Raw K8s → OpenShift', w: 'Week 14', ic: 'layers', lec: ['Platform-as-a-Product', 'OpenShift Official Courses & Certificates', 'OpenShift Architecture & CRC', 'OpenShift Cluster Architecture'], hands: ['Deploying & Managing OpenShift CRC', 'Control Plane Deep Dive', 'Operators & Health Monitoring', 'RBAC & Resource Quotas'], lab: 'Implementing Ingress NetworkPolicies in Kubernetes' },
      { t: 'Automation with Ansible', w: 'Weeks 15, 16', ic: 'refresh', lec: ['Configuration Management Overview', 'Ansible Architecture & Components', 'Ad-Hoc Commands', 'Playbooks, Modules, Facts & Variables', 'Loops & Conditions'], hands: ['Inventory & ad-hoc modules', 'Playbooks for users, groups & services'], lab: 'OpenShift CLI & GUI Essentials · End-to-End Automation with Ansible', cs: 'OpenShift Administration RBAC · Secrets Management with Ansible Vault' },
      { t: 'Amazon AWS Cloud Provider', w: 'Week 17', ic: 'cloud', lec: ['Cloud Models & Why AWS', 'EC2, AMI, Security Groups, Elastic IP', 'S3 & Storage Services', 'AWS Data Pipeline & CloudFormation'], hands: ['EC2 + key pair + Security Group', 'Install Apache & test remotely'], lab: 'Advanced Configuration Management with Ansible Playbooks', cs: 'AWS VPC Automation with Python Boto3' },
      { t: 'SRE & Continuous Monitoring', w: 'Week 18', ic: 'chart', lec: ['SRE Fundamentals vs DevOps', 'SLAs, SLOs, SLIs & Error Budgets', 'Metrics vs Logs vs Traces', 'Prometheus & Grafana'], hands: ['Deploy Prometheus & Grafana for server monitoring'], lab: 'AWS Cloud Networking: VPC & EC2 Core Infrastructure', cs: 'Deploying Secure Web Apps on Google Cloud (GCP)' },
      { t: 'VCS/SCM Git & GitHub', w: 'Self-Paced (Recorded)', ic: 'branch', self: true, lec: ['Git Basics & Comparisons', 'Branching & Merging', 'Remote Repos: Clone / Pull / Push', 'Pull Requests & Reviews'], hands: ['GitHub SSH auth', 'Feature branching workflow', 'PR management & merging'] },
      { t: 'IaC with Terraform', w: 'Week 19', ic: 'layers', lec: ['What is Terraform', 'Install on Win / Linux / Mac', 'Managing Local Resources', 'Managing Resources on AWS'], lab: 'Continuous Monitoring with Prometheus & Grafana', cs: 'K8s Monitoring: kube-prometheus-stack via Helm' },
      { t: 'CI/CD with Jenkins · GitOps with ArgoCD', w: 'Week 20', ic: 'pipeline', lec: ['Jenkins Getting Started', 'Freestyle & Pipeline Jobs', 'Continuous Delivery with Jenkins', 'GitOps with ArgoCD'], hands: ['Install Jenkins, users & plugins', 'Stack of jobs (pipeline)', 'GitOps with Argo CD lab'], lab: 'Terraform Infrastructure as Code on AWS', cs: 'Automated VM Provisioning with Vagrant' },
      { t: 'Security in DevOps – DevSecOps', w: 'Week 21', ic: 'shield', lec: ['Shift-Left Security', 'Secrets with HashiCorp Vault', 'Vulnerability Scanning with Trivy', 'Policy Enforcement with Kyverno'], hands: ['Trivy & SonarQube in Jenkins', 'Vault secrets on Kubernetes', 'Kyverno admission policies'], lab: 'Jenkins CI/CD & GitOps via ArgoCD', cs: 'End-to-End GitOps with GitHub Actions & ArgoCD' },
      { t: 'Final Mentor Labs & Final Projects', w: 'Projects', ic: 'rocket', lec: ['5 Final Mentor-Led Projects', '1 Special Advanced Case Study Project'], lab: 'Container Vulnerability Scanning with Trivy', cs: 'Secure CI/CD Pipeline using Jenkins & SonarQube' },
      { t: 'Final-Course Exam', w: 'Live exam', ic: 'award', exam: true, lec: ['Linux · Bash · Python · Docker · Kubernetes · OpenShift', 'Ansible · IaC · CI/CD · Monitoring · Cloud · DevSecOps'] },
      { t: 'Final One-to-One Interview', w: '20 – 30 min', ic: 'users', lec: ['Introduction & Technical Overview', 'Architecture & System Design Discussion', 'Live Troubleshooting Scenarios', 'Direct Feedback & Assessment'] },
      { t: 'Receiving Your Verified Certificate', w: 'Graduation', ic: 'award', lec: ['شهادة معتمدة موقعة من م. جمال محمد', 'Verification ID للشركات تشوف الملف الكامل'] }
    ],
    projects: [
      { t: 'Enterprise CI/CD Workflow Automation using Jenkins', type: 'Mentor Project', ic: 'pipeline', d: 'Pipeline كامل من الـ commit webhook لحد deploy بـ Docker: build و unit tests بـ Maven/JUnit، quality gates، وتنبيهات Email/Slack.', tools: ['Jenkins', 'GitHub', 'Maven', 'JUnit', 'Docker', 'Bash'] },
      { t: 'Server Provisioning & Configuration Management using Ansible', type: 'Mentor Project', ic: 'refresh', d: 'Control node بيدير servers كتير: inventories، playbooks و roles، Jinja2 templates، security hardening وفحص الـ compliance بـ --check.', tools: ['Ansible', 'RHEL / Ubuntu', 'YAML', 'Jinja2', 'OpenSSH'] },
      { t: 'Infrastructure Monitoring, Metrics & Alerting', type: 'Mentor Project', ic: 'chart', d: 'منظومة مراقبة كاملة: Prometheus و Node Exporter، dashboards في Grafana، alert rules و Alertmanager مع Slack / Email / PagerDuty.', tools: ['Prometheus', 'Grafana', 'Alertmanager', 'Node Exporter', 'Zabbix'] },
      { t: 'Scalable Container Orchestration using Docker & Kubernetes', type: 'Mentor Project', ic: 'wheel', d: 'Microservices على cluster متعدد الـ nodes: rolling updates بدون downtime، Liveness/Readiness probes، HPA و Ingress و service discovery.', tools: ['Kubernetes', 'Docker', 'kubectl', 'NGINX Ingress', 'YAML'] },
      { t: 'Production Cloud Infrastructure & Security on AWS', type: 'Mentor Project', ic: 'cloud', d: 'بنية multi-tier على AWS: VPC و subnets و NAT، EC2، RDS، S3، IAM roles بأقل صلاحيات، ومراقبة بـ CloudWatch.', tools: ['VPC', 'EC2', 'S3', 'RDS', 'Route 53', 'IAM', 'CloudWatch'] },
      { t: 'Enterprise GitHub Actions Workflow & Cloud Deployment', type: 'Special Adv. Case Study', ic: 'rocket', d: 'Serverless CI/CD بـ GitHub Actions: Docker Buildx multi-arch، GitHub Secrets، matrix builds، push لـ Docker Hub / AWS ECR و deploy محمي بـ approvals.', tools: ['GitHub Actions', 'Docker Buildx', 'AWS ECR', 'YAML'] }
    ],
    /* extra sections of the course page (courses.html#devops-diploma). Every block shows only when it has data. */
    page: {
      /* the full syllabus (the 47-page brochure); every "المنهج PDF" link on the page opens it */
      pdf: 'assets/files/DevOps_Engineer_Diploma_2026_Senior_Academy.pdf', pdfSize: '47 صفحة · 7 MB',
      outcomes: [
        'تبني وتدير سيرفرات Linux وتكتب Bash scripts تأتمت بيها شغلك اليومي',
        'تحوّل أي تطبيق لـ containers بـ Docker وتشغّله على Kubernetes و OpenShift',
        'تبني CI/CD pipeline كاملة بـ Jenkins و GitHub Actions، وتعمل GitOps بـ ArgoCD',
        'تجهّز servers كتير مرة واحدة بـ Ansible، وتبني infrastructure على AWS بـ Terraform',
        'تراقب السيستم بـ Prometheus و Grafana وتظبط alerts قبل ما المشكلة توصل للعميل',
        'تأمّن الـ pipeline بأدوات DevSecOps زي Trivy و SonarQube و Vault',
        'تحل مشاكل production حقيقية (Troubleshooting) وتشرح قراراتك في الإنترفيو',
        'يبقى معاك 6 مشاريع على GitHub تحطها في الـ CV وتتكلم عنها في أي إنترفيو'
      ],
      positions: ['Junior DevOps Engineer', 'Cloud Engineer', 'Site Reliability Engineer (SRE)', 'Platform Engineer', 'Build & Release Engineer', 'Linux / System Administrator'],
      /* salary range after the diploma: fill to show it, e.g. 'من [X] لـ [Y] ج.م شهريًا للـ Junior' */
      salary: '',
      /* videos: put a YouTube link or an .mp4 in url and the card plays it; empty url shows "الفيديو قريبًا" */
      videos: [
        { t: 'فيديو تعريفي بالدبلومة', d: 'الـ 21 أسبوع في دقايق: هتتعلم إيه، وهتطلع بإيه.', img: 'assets/photos/grad-1.jpg', url: '' },
        { t: 'نظام الـ Dual Mentorship', d: 'محاضر + 2 Mentors بيتابعوا معاك اللابات والتاسكات لحد ما تخلص.', img: 'assets/photos/mentor-1.jpg', url: '' },
        { t: 'الإنترفيو النهائي One-to-One', d: '20 – 30 دقيقة: System Design و Troubleshooting و Feedback مباشر.', img: 'assets/photos/gamal-speaking.jpg', url: '' }
      ],
      mentorship: [
        ['users', 'المحاضر', 'م. جمال محمد بيشرح كل محاضرة لايف، من أول يوم لآخر يوم بنفس الأسلوب.'],
        ['group', '2 Mentors', 'بيحضروا معاك الـ Mentor Labs ويحلوا مشاكل التاسكات خطوة بخطوة.'],
        ['flask', 'متابعة التاسكات', 'كل Case Study بتسلّمها بتتراجع، وبتاخد عليها feedback قبل اللي بعدها.']
      ],
      week: [
        ['play', 'محاضرة لايف أسبوعية', '6 ساعات في الفرع أو على Zoom: شرح + Hands-on بإيدك جوه المحاضرة.'],
        ['users', 'Mentor Lab مباشر', 'Offline أو Online مع الـ Mentor: بتحل لاب المرحلة وتسأل في أي حاجة وقفت معاك.'],
        ['flask', 'Case Study متقدمة (أونلاين)', 'مشكلة troubleshooting من شغل الشركات، بنناقشها ونحلها لايف مع بعض. 16 Case Study في الدبلومة كلها.'],
        ['refresh', 'مراجعة من التسجيلات', 'أي محاضرة أو لاب متسجل، ترجعله في أي وقت (Lifetime Access).']
      ],
      /* how the two options compare (the 20% recorded discount) */
      recorded: { inc: ['المحاضرات', 'اللابات', 'الإنترفيو النهائي', 'الشهادة الموثقة'], upgrade: 'ابدأ بالتسجيلات النهارده، ولو حبيت تحضر لايف مع دفعة جاية بعد كده بتدفع الفرق بس.' },
      gift: 'احجز قبل بداية الدفعة وخد كورس Linux Administration 1 المسجل هدية، تذاكره قبل أول محاضرة.',
      company: 'شركتك هتدفع؟ بنطلع فواتير إلكترونية رسمية حتى لو لمتدرب واحد.',
      after: [
        ['book', 'مراجعة الـ CV و LinkedIn', 'نظبطلك الـ CV والبروفايل يتكلموا بلغة الـ DevOps اللي الشركات بتدور عليها.'],
        ['users', 'Mock Interviews', 'إنترفيوهات تجريبية قبل ما تقدّم، عشان أول إنترفيو حقيقي ما يبقاش أول مرة.'],
        ['briefcase', 'ترشيح لفرص شغل', 'بنرشّح خريجينا للشركات اللي بتطلب منا، وبننزل الوظايف على صفحة وظائف في المجال.'],
        ['globe', 'Community مدى الحياة', 'Gamal Mohammad DevOps & Cloud Community: أسئلة، فرص، ومحتوى جديد بعد التخرج.']
      ],
      next: [['devops-workshop', '25 مشروع enterprise تكمّل بيهم الـ Portfolio'], ['aws-pro', 'تتخصص Cloud وتاخد 3 شهادات AWS'], ['openshift', 'تتخصص Platform Engineering على Red Hat'], ['kubernetes', 'تتعمق في Kubernetes وتدخل امتحان CKA']],
      laptop: [
        ['layers', 'RAM', '16 GB. الـ 8 GB بتمشي لحد Kubernetes، لكن OpenShift CRC في أسبوع 14 محتاج 16'],
        ['terminal', 'المعالج', '4 Cores على الأقل (Core i5 / Ryzen 5 أو أعلى)، والـ Virtualization متفعّل من الـ BIOS'],
        ['container', 'المساحة', 'SSD فيه 100 GB فاضيين على الأقل'],
        ['globe', 'السيستم', 'Windows أو macOS أو Linux، وبنسطب Ubuntu 22.04 على VM مع بعض في أسبوع 2'],
        ['cloud', 'حساب Cloud', 'AWS Free Tier (وحساب GCP تجريبي لـ Case Study واحدة)، الاتنين محتاجين كارت بنكي للتفعيل، وبنعلمك تقفل الـ resources بعد كل لاب عشان ما يتحسبش عليك فلوس']
      ],
      faq: [
        ['لو فاتتني محاضرة؟', 'كل المحاضرات واللابات بتتسجل ومتاحة ليك مدى الحياة. بتتفرج على اللي فاتك وتحل اللاب مع الـ Mentor.'],
        ['أحضر في الفرع ولا أونلاين؟', 'الدبلومة Hybrid: نفس المحاضرة لايف في فرع مدينة نصر وعلى Zoom في نفس الوقت، اختار اللي يناسبك.'],
        ['الدفع إزاي؟', 'على دفعتين: 50% حجز (6,000 ج.م) و 50% بعد 4 أسابيع من البداية.'],
        ['أنا خدت كورس قبل كده في Senior، ليا خصم؟', 'أيوه، 20% على الكورس التاني. اكتب الاسم ورقم الموبايل اللي سجلت بيهم قبل كده وإحنا بنتأكد. الخصم ده مش بيتجمع مع خصم التسجيلات.'],
        ['التسجيلات فيها إيه؟', 'المحاضرات واللابات والإنترفيو النهائي والشهادة الموثقة، بخصم 20% عن سعر اللايف.'],
        ['محتاج خلفية إيه؟', 'خلفية IT أو برمجة أو شبكات أو System Admin، أو طالب / خريج حاسبات أو هندسة حاسبات أو اتصالات. أساسيات Linux ميزة مش شرط، ومعاك كورس Linux Admin 1 المسجل هدية تبدأ بيه.'],
        ['محتاج لابتوب بمواصفات إيه؟', 'RAM 16 GB (أقل حاجة 8)، SSD فيه 100 GB فاضيين، والـ Virtualization متفعّل. التفاصيل في قسم "اللابتوب والبيئة".'],
        ['الإنترفيو النهائي بيبقى إزاي؟', 'One-to-One لايف مع المحاضر من 20 لـ 30 دقيقة ومتسجل: تعريف بنفسك ومشاريعك، نقاش System Design، سيناريوهات Troubleshooting، وفي الآخر feedback مباشر عن جاهزيتك للشغل. محتاج كاميرا ومايك ونت ثابت.'],
        ['الـ Case Studies يعني إيه؟', 'جلسات أونلاين منفصلة عن المحاضرة، بنحل فيها مشكلة متقدمة من شغل الشركات (HA و Autoscaling، Disaster Recovery بـ Velero، Ansible Vault، GitOps...) ونناقش الحل لايف.'],
        ['ممكن أشوف المنهج كامل؟', 'أيوه، المنهج كامل PDF (47 صفحة) فيه كل أسبوع بالمحاضرة واللاب والـ Case Study، وتفاصيل الـ 6 مشاريع النهائية. الرابط في قسم المنهج.'],
        ['الشهادة معتمدة؟', 'شهادة Senior موقعة من م. جمال محمد وبرقم Verification ID. أي شركة تقدر تتحقق منها وتشوف ملفك كامل والإنترفيو المسجل.'],
        ['بعد ما أخلص في دعم في الشغل؟', 'مراجعة CV و LinkedIn، Mock Interviews، ترشيح لفرص شغل، و Community مدى الحياة.'],
        ['شركتي ممكن تدفع؟', 'أكيد، بنطلع فواتير إلكترونية رسمية حتى لو لمتدرب واحد. ابعتلنا على واتساب ونبعت عرض السعر.'],
        /* refund policy, approved 7 Dec 2026 */
        ['لو حبيت أنسحب؟', 'قبل بداية الدفعة تقدر تسترد الحجز كامل. بعد أول محاضرة وقبل الأسبوع التالت تقدر تنقل لدفعة جاية من غير أي رسوم. بعد كده مفيش استرداد، لكن تقدر تنقل لدفعة جاية مرة واحدة.']
      ],
      /* graduates' real projects: { name, t, url (GitHub), img } — the block shows when the list has items */
      gradProjects: [],
      /* example ID for the verification demo on the course page */
      verifyId: 'SA-DEVOPS-2026-04817'
    }
  });

  /* ---------- new tracks from the official course files ---------- */
  SD.courses.splice(1, 0,
    { id: 'aws-pro', cat: 'cloud', icon: 'cloud', title: 'دبلومة Professional AWS Cloud Engineer', en: 'Professional AWS Cloud Engineer Diploma', level: 'من Associate لـ Professional', lectures: 20, mode: 'Hybrid (Offline / Online)', days: '', time: '', starts: [], seats: 12, flagship2: true,
      desc: '10 مراحل و 20 محاضرة، كل محاضرة ليها Lab عملي: من أساسيات AWS لحد تصميم بيئات enterprise متعددة الحسابات، بتجهيز لـ 3 شهادات AWS.',
      tools: ['VPC', 'EC2', 'S3', 'EBS', 'EFS', 'IAM', 'RDS', 'Aurora', 'DynamoDB', 'Route 53', 'CloudFront', 'WAF', 'Lambda', 'SQS', 'SNS', 'EventBridge', 'API Gateway', 'CloudWatch', 'CloudTrail', 'KMS', 'Organizations', 'Control Tower', 'Transit Gateway', 'DMS', 'MGN', 'CloudFormation', 'CDK', 'SSM', 'GuardDuty', 'Security Hub'],
      roadmap: ['Cloud Essentials & Foundations', 'Core Infrastructure (Compute & Storage)', 'Networking & Identity Management', 'High Availability & Scaling', 'Database Mastery & Global Content Delivery', 'Serverless & Application Integration', 'Governance & Security Operations', 'Enterprise Governance & Advanced Networking', 'Migration, Automation & Business Continuity', 'Professional Security & Capstone Synthesis'],
      phases: [
        { t: 'Phase 1: Foundation & Associate Mastery', sub: 'Lectures 1 – 12 · AWS Certified Cloud Practitioner & Solutions Architect – Associate', goal: 'Mastering the core AWS ecosystem', from: 0 },
        { t: 'Phase 2: Professional Solutions Architecture', sub: 'Lectures 13 – 20 · AWS Certified Solutions Architect – Professional', goal: 'Designing complex, multi-account enterprise environments', from: 12 }
      ],
      modules: [
        ['Cloud Economics & Infrastructure', 'IaaS/PaaS/SaaS، الـ 6 Advantages of Cloud، Regions و AZs و Edge Locations، و Shared Responsibility Model.', 'Account Governance & Budgeting: MFA للـ root، IAM admin users و AWS Budgets بتنبيهات.'],
        ['Core Building Blocks (Compute & Storage)', 'EC2 instance families، مقدمة ECS/EKS، S3 و EBS و EFS، ومقدمة CloudFormation.', 'Hybrid Storage & Web Deployment: web server بـ User Data، S3 static hosting و EFS مشترك.'],
        ['VPC & Identity', 'CIDR و Subnetting، Route Tables، IGW و NAT، IAM Policies و Roles و Least Privilege.', 'The Secure Perimeter: VPC من الصفر و IAM Role بين EC2 و S3 بدون credentials.'],
        ['Elasticity & High Availability', 'Vertical vs Horizontal scaling، Auto Scaling Groups، ALB vs NLB.', 'Self-Healing Infrastructure: fleet بيعمل scale ويستبدل الـ nodes البايظة.'],
        ['Advanced Data Storage & Management', 'S3 storage classes و Lifecycle و Versioning، EBS GP3 vs IO2 و Snapshots.', 'Data Lifecycle Automation: Cross-Region Replication وأرشفة تلقائية.'],
        ['Database Strategies (SQL & NoSQL)', 'RDS Multi-AZ و Read Replicas، Aurora Global، DynamoDB و DAX.', 'Database Resilience: Aurora Multi-AZ ومحاكاة failover.'],
        ['Edge Services & Global Traffic', 'Route 53 routing policies، CloudFront CDN و WAF.', 'Global Content Acceleration: CloudFront مع health checks لتحويل الـ traffic وقت الأعطال.'],
        ['Serverless & Event-Driven Design', 'Lambda، SQS و SNS و EventBridge، و API Gateway.', 'Serverless Microservices: فورم "Contact Us" بـ API Gateway و Lambda و SNS و DynamoDB.'],
        ['Governance, Monitoring & Security', 'CloudWatch و CloudTrail، AWS Config و KMS envelope encryption.', 'SOC Lite: dashboard للـ API calls غير المصرح بيها وتشفير S3 بـ CMKs.'],
        ['The Well-Architected Framework', 'الـ 6 Pillars: Operational Excellence، Security، Reliability، Performance، Cost، Sustainability.', 'Architecture Audit: مراجعة setup قديم وإعادة تصميمه.'],
        ['Migration & Hybrid Connectivity', 'AWS DMS و Snowball Edge و DataSync، Site-to-Site VPN vs Direct Connect.', 'Live Migration: نقل داتابيز من on-premise بأقل downtime.'],
        ['Certification Workshop', 'مراجعة امتحانات Cloud Practitioner و SAA، أسئلة تدريبية وإدارة الوقت.', 'Architecture Audit تدريبي على نمط الامتحان.'],
        ['Enterprise Governance & Multi-Account Strategy', 'AWS Organizations و OUs و SCPs، Control Tower و centralized logging.', 'Organizational Guardrails: SCPs لمنع regions وخدمات مكلفة.'],
        ['Advanced Networking & Private Connectivity', 'Transit Gateway (hub-and-spoke)، VPC Endpoints و PrivateLink.', 'The Enterprise Hub: ربط VPCs من حسابات مختلفة ووصول private لـ S3.'],
        ['Mass Migration & App Modernization', 'الـ 7 Rs of Migration، AWS MGN و App2Container.', 'Large Scale Rehosting: نقل مجموعة servers من بيئة on-premise.'],
        ['Business Continuity & Disaster Recovery', 'Backup & Restore، Pilot Light، Warm Standby، Multi-Site Active-Active، و RTO/RPO.', 'Regional Failover: Warm Standby بين region-ين و recovery بضغطة.'],
        ['IaC at Scale', 'CloudFormation StackSets و AWS CDK، و Systems Manager للـ patching.', 'Global Stack Deployment: security baseline على 3 حسابات في نفس الوقت.'],
        ['Advanced Security & Cost Intelligence', 'GuardDuty و Security Hub و Macie، Cost Explorer و CUR.', 'Automated Incident Response: Lambda بتعزل EC2 لو GuardDuty اكتشف brute-force.'],
        ['Training Day: Solutions Architect Professional', 'تفكيك أسئلة SAP الطويلة، multi-tier logic وسيناريوهات enterprise.', 'Exam drills على نمط Professional.'],
        ['Capstone: "The Global Enterprise Transformation"', 'شركة retail بداتا سنتر قديم محتاجة تنتقل لـ AWS عالميًا: 99.99% availability، PCI-DSS، و multi-account لـ Dev/Test/Prod.', 'Design → Implementation بـ CloudFormation → Security بـ SCPs و WAF → Testing بمحاكاة سقوط Region → عرض التكلفة والأمان والتوسع.']
      ],
      project: 'Capstone "The Global Enterprise Transformation": Multi-Region VPCs و Transit Gateway و Aurora Global، SCPs و WAF، ومحاكاة سقوط Region كاملة.',
      cert: 'AWS Cloud Practitioner · SAA-C03 · SA Professional',
      req: 'يجب أن يكون المتدرب من خلفية IT أو برمجة أو شبكات أو System Admin، أو طالب/خريج حاسبات ومعلومات أو هندسة حاسبات أو اتصالات.',
      bonuses: ['محاضر واحد طوال الرحلة: Eng. Gamal Mohammad (DevOps and Cloud Talent Advisor)', 'دعم Mentor ودعم فني من البداية للنهاية + محاضرات تطبيق أسبوعية لحل المشاكل', 'المحاضرات بتتسجل ومتاحة في أي وقت (Hybrid Course)', 'إعادة حضور مجموعة لاحقة مجانًا مرة واحدة للمراجعة', 'حضور أي Sessions تمارين مستقبلية حتى بعد انتهاء الكورس', 'مجتمع Gamal Mohammad DevOps Community مستمر بعد الكورس', 'فواتير إلكترونية رسمية للشركات حتى لو لمتدرب واحد'] },

    { id: 'rhcsa', cat: 'redhat', icon: 'terminal', title: 'Red Hat Linux System Administration v10', en: 'RHCSA – Red Hat System Administration (RHEL 10)', level: 'مبتدئ – متوسط', mode: 'Hybrid (Offline / Online)', days: '', time: '', starts: [], seats: 12,
      desc: 'أساس كل مسارات Red Hat و DevOps: إدارة RHEL 10 من الـ terminal بثقة، وتجهيز كامل لامتحان RHCSA مع المحاضر اللي حقق 100% في الامتحان.',
      tools: ['RHEL 10', 'Bash', 'systemd', 'dnf', 'SELinux', 'firewalld', 'LVM', 'NFS', 'Podman', 'SSH'],
      modules: [
        ['Linux Administration I (RH124)', 'الـ command line، الـ file system، المستخدمين والجروبات والصلاحيات، processes و services، SSH، الـ logs، الشبكات وإدارة الـ packages.'],
        ['Linux Administration II (RH134)', 'Bash scripting، جدولة المهام، SELinux، الـ partitions و LVM، NFS و autofs، الـ boot process، firewalld، و containers بـ Podman.'],
        ['RHCSA Exam Preparation (EX200)', 'Mock exams على نمط الامتحان العملي، سرعة ودقة، واستخدام documentation Red Hat.']
      ],
      project: 'سيرفر RHEL كامل من الصفر: users و storage و networking و SELinux و services مظبوطين على نمط الامتحان.',
      cert: 'تجهيز لـ RHCSA (EX200)', note: 'تفاصيل المنهج حسب مسار Red Hat الرسمي RH124 + RH134 على RHEL 10.' },

    { id: 'rhce', cat: 'redhat', icon: 'refresh', title: 'RHCE: Linux Automation with Ansible', en: 'Red Hat Enterprise Linux Automation with Ansible (RH294 / EX294)', level: 'متوسط – متقدم', mode: 'Hybrid (Offline / Online)', days: '', time: '', starts: [], seats: 12,
      desc: 'من صفر Ansible لمستوى enterprise automation: playbooks و roles و Vault و Jinja2، وأتمتة إدارة RHEL بالكامل، مع مرحلة تجهيز مخصصة لامتحان RHCE (EX294).',
      tools: ['Ansible', 'RHEL', 'YAML', 'Jinja2', 'Ansible Vault', 'Galaxy', 'Collections', 'VS Code', 'LVM', 'firewalld', 'SELinux'],
      prereq: ['RHCSA Knowledge/Certification', 'Linux Essentials', 'SSH Key Authentication', 'Text Editor Proficiency', 'Basic Networking & Security', 'No Prior Ansible Required'],
      audience: ['System admins', 'Developers', 'Cloud engineers', 'Aspiring DevOps professionals'],
      outcomes: ['Install & Configure Ansible: control node وبيئة تطوير في VS Code', 'Write Production Playbooks لأتمتة مهام multi-node', 'Implement Task Logic: loops و conditionals و handlers و error controls', 'Secure Sensitive Data بـ Ansible Vault', 'Deploy Dynamic Files بـ Jinja2 templates', 'Reuse & Structure Code بـ Roles و Content Collections', 'Automate RHEL: users و LVM و networking و firewalls و packages و services', 'Pass the EX294 Exam: مهارات عملية لامتحان RHCE الرسمي'],
      modules: [
        ['Introduction to Ansible & Environment Setup', 'Agentless architecture، control vs managed nodes، ansible.cfg، و VS Code بـ Ansible extensions و YAML linters.'],
        ['Developing Automation Content & Inventories', 'Static و dynamic inventories، plays و tasks و modules، --check و --diff، و troubleshooting.'],
        ['Variable Management & Sensitive Data Security', 'Variables في كل المستويات، facts و magic variables، و Ansible Vault.'],
        ['Task Control & Execution Logic', 'when، loops على lists و dicts، handlers، و block / rescue / always.'],
        ['File Deployment & Template Customization', 'إدارة الملفات والصلاحيات على الـ hosts، و Jinja2 templates ديناميكية.'],
        ['Automation at Scale & Code Reuse', 'import_playbook و include_tasks، host patterns، Roles و Galaxy و Content Collections.'],
        ['Automating Linux System Administration', 'Users و sudoers و SSH keys، disks و LVM و mounts، firewalld و SELinux و systemd، و DNF/YUM.'],
        ['Dedicated RHCE Exam Preparation (EX294)', 'Timed mock exams لمدة 4 ساعات على نمط الامتحان، بناء بيئة multi-node كاملة، سرعة ودقة واستخدام الـ documentation.']
      ],
      project: 'بناء بيئة Linux متعددة الـ nodes بالكامل بـ Ansible playbooks و roles من الصفر، على نمط امتحان EX294.',
      cert: 'Red Hat Certified Engineer – RHCE (EX294)' },

    { id: 'openshift', cat: 'redhat', icon: 'wheel', title: 'OpenShift Platform Engineer', en: 'Red Hat OpenShift: DO180 · DO280 · DO380', level: 'متقدم', hours: 25, mode: 'Hybrid (Offline / Online)', days: '', time: '', starts: [], seats: 10,
      desc: 'مسار OpenShift الكامل على 3 مستويات: تشغيل cluster في الإنتاج (DO180)، إعداده وتأمينه (DO280)، وإدارته على نطاق enterprise بـ GitOps و OADP و LDAP/OIDC (DO380).',
      tools: ['OpenShift', 'oc', 'Operators', 'ArgoCD', 'OADP / Velero', 'Keycloak', 'LDAP', 'Prometheus', 'Alertmanager', 'Vector', 'MachineConfigPools'],
      prereq: ['Linux Admin I – Containers is a Must', 'OpenShift DO180 – DO280 is a Must (لمستوى DO380)'],
      audience: ['Experienced system administrators', 'Platform engineers', 'DevOps engineers', 'Cloud administrators', 'Site reliability engineers (SREs)'],
      positions: ['OpenShift/Kubernetes Platform Administrator', 'DevOps/Automation Engineer', 'Site Reliability Engineer (SRE)', 'Cloud Operations Engineer', 'Infrastructure Engineer', 'Senior Linux System Administrator', 'CI/CD Engineer (OpenShift Pipelines/GitOps)', 'Enterprise Architect (container platforms)'],
      levels: [
        { code: 'DO180', t: 'OpenShift Administration I', d: 'Operating a production cluster: الـ web console و oc CLI، نشر التطبيقات، الـ pods و deployments و services و routes، والـ storage.' },
        { code: 'DO280', t: 'OpenShift Administration II', d: 'Configuring a production cluster: الـ authentication و RBAC، الـ quotas و limits، الـ network security، الـ Operators والتحديثات. تجهيز لـ EX280.' },
        { code: 'DO380', t: 'OpenShift Administration III', d: 'Scaling Kubernetes deployments in the enterprise · 25 ساعة · تجهيز لـ Red Hat Certified Specialist in OpenShift Automation and Integration (EX380).' }
      ],
      modules: [
        ['Authentication & Enterprise Identity', 'ربط OpenShift بـ LDAP و Keycloak (OIDC)، IdentityProviders، group sync و ClusterRoleBinding.'],
        ['Trusted TLS Certificates', 'استبدال شهادات الـ ingress بـ trusted CA، TLS secrets للـ services، والتجديد والتحقق بـ OpenSSL.'],
        ['Backup, Restore & Migration using OADP', 'OADP Operator، BackupStorageLocation و VolumeSnapshotLocation، backups مجدولة و restore بـ Velero.'],
        ['Cluster Partitioning & Dedicated Node Pools', 'MachineConfigPools، labels و selectors، kernel params و sysctl، و oc adm.'],
        ['Advanced Pod Scheduling', 'Taints و tolerations، affinity و anti-affinity، PDBs، و default node selectors.'],
        ['Monitoring & Metrics (Prometheus Stack)', 'Alert rules مخصصة، silencing في Alertmanager، وتشخيص الأعطال بالـ metrics.'],
        ['Logging Infrastructure (Vector)', 'جمع logs كل الـ nodes والمشاريع، forwarding لأنظمة خارجية، و Event Router.'],
        ['GitOps Implementation with ArgoCD', 'OpenShift GitOps Operator، Git كـ single source of truth، sync policies، و auto-deploy.'],
        ['Bonus: EX380 Alignment', 'كل module مربوط مباشرة بأهداف امتحان EX380.']
      ],
      project: 'Cluster OpenShift جاهز للـ enterprise: LDAP/OIDC، TLS موثوق، backups بـ OADP، node pools معزولة و GitOps بـ ArgoCD.',
      cert: 'EX280 · EX380 (OpenShift Automation and Integration)' }
  );

  /* ---------- DevOps Workshop – Advanced Diploma (25 projects, from the official PDF) ---------- */
  SD.courses.splice(2, 0,
    { id: 'devops-workshop', cat: 'cicd', icon: 'rocket', title: 'DevOps Workshop – Advanced Diploma', en: 'DevOps Workshop Advanced Diploma · 25 Projects', level: 'متقدم (معرفة بأدوات DevOps)', mode: 'Live Online + Recorded', days: '', time: '', starts: [], seats: 12, flagship3: true,
      desc: '25 مشروع enterprise على إيدك: 9 مشاريع Live مع المحاضر، 8 Recorded Labs، و 8 Case Study Projects، من الـ on-premises لحد Kubernetes و Service Mesh و DevSecOps.',
      included: [[25, 'مشروع عملي', 'Total Projects'], [9, 'مشروع Live', 'Lectures Projects'], [8, 'مشروع مسجل', 'Recorded Projects'], [8, 'Case Study', 'Case Study Projects']],
      prereq: ['DevOps Tools Knowledge'],
      audience: ['System Admins', 'Developers', 'Cloud Engineers', 'Aspiring DevOps Professionals'],
      tools: ['Linux', 'Bash', 'Vagrant', 'Nginx', 'Tomcat', 'MySQL', 'RabbitMQ', 'Memcached', 'Nagios', 'Zabbix', 'AWS EC2', 'VPC', 'RDS', 'S3', 'Route 53', 'Ansible', 'AWX', 'Docker', 'Docker Compose', 'Kubernetes', 'Helm', 'Terraform', 'Jenkins', 'GitHub Actions', 'ArgoCD', 'OpenShift', 'Istio', 'Kiali', 'Jaeger', 'Prometheus', 'Grafana', 'Amazon EKS', 'GKE', 'Kyverno', 'Velero', 'HashiCorp Vault', 'SonarQube', 'Nexus', 'Trivy'],
      phases: [
        { t: 'Lectures Projects · 9 مشاريع Live', sub: 'Type: Live Online', goal: 'بناء الأساس مع المحاضر خطوة بخطوة', from: 0 },
        { t: 'Recorded Projects · 8 مشاريع مسجلة', sub: 'Type: Recorded Lab Project', goal: 'أتمتة وترحيل نفس الأنظمة على Cloud و Kubernetes', from: 9 },
        { t: 'Case Study Projects · 8 مشاريع', sub: 'Type: Case Study Task Lab', goal: 'سيناريوهات enterprise متقدمة: Security و DR و Service Mesh', from: 17 }
      ],
      modules: [
        ['Building a Multi-Tier Java Web Application On-Premises', 'تطبيق Java متعدد الطبقات محليًا: Nginx و Tomcat و MySQL و Memcached و RabbitMQ على VMs بـ Vagrant.'],
        ['Enterprise Infrastructure Monitoring with Nagios and Zabbix', 'مراقبة بنية كاملة بـ Nagios و Zabbix و SNMP مع plugins مخصصة بـ Bash/Python.'],
        ['Deploying a Profile Web Application on AWS (IaaS & Cloud-Native Services)', 'نشر تطبيق على AWS باستخدام EC2 و VPC و RDS و S3 و Route 53.'],
        ['Building and Configuring the AWX Ansible Automation Management Platform', 'بناء منصة AWX وربطها بـ Git لتشغيل playbooks و roles على السيرفرات.'],
        ['Containerizing a Multi-Tier Application', 'تحويل تطبيق multi-tier لـ containers بـ Docker و Docker Compose.'],
        ['Deploying a Multi-Tier Web Application on Kubernetes', 'نشر التطبيق على Kubernetes بـ manifests كاملة و kubectl.'],
        ['Terraform AWS Workshop: Building a Secure, Scalable Multi-Tier Infrastructure', 'VPC و ALB و Auto Scaling و RDS و DynamoDB و IAM بالكود عن طريق Terraform.'],
        ['End-to-End Delivery Pipelines: Jenkins, GitHub Actions & ArgoCD', 'Pipelines كاملة من الـ commit لحد Kubernetes بـ Jenkins و GitHub Actions و ArgoCD.'],
        ['Building and Managing Microservices with OpenShift Service Mesh', 'Microservices على OpenShift مع Service Mesh و Kiali و Jaeger و Prometheus و Grafana.'],
        ['Automated Provisioning of a Multi-Tier Java On-Premises Web App via Shell Scripting', 'أتمتة بناء التطبيق كله بـ Bash scripts بدل الخطوات اليدوية.'],
        ['Proactive Infrastructure Monitoring with Zabbix', 'Zabbix Server و Agents لمراقبة Nginx و RabbitMQ و Memcached و الـ app servers.'],
        ['Cloud Migration of a Multi-Tier Java Application Using AWS EC2 and Route 53', 'ترحيل التطبيق من on-premises لـ AWS بـ VPC و EC2 و Route 53 و Security Groups.'],
        ['Enterprise Ansible Automation Platform: AWX Deployment on Kubernetes', 'تشغيل AWX على Kubernetes بـ AWX Operator وإدارة سيرفرات AWS EC2.'],
        ['Cloud-Native Kubernetes Infrastructure Orchestration with AWX and Helm Telemetry Stack', 'Cluster بـ kubeadm و Calico عن طريق AWX، ومراقبة بـ kube-prometheus-stack و Helm.'],
        ['Automated AWS PaaS/IaaS Multi-Tier Infrastructure Deployment via Terraform', 'EC2 و ALB و RDS و ElastiCache و Amazon MQ بـ Terraform.'],
        ['Enterprise Automated Build & Containerization Pipeline using Jenkins & GitHub Actions', 'Build و containerization تلقائي ورفع على Docker Hub بـ Jenkins و GitHub Actions.'],
        ['GitOps-Driven Continuous Deployment for Microservices using ArgoCD & Kubernetes', 'GitOps كامل بـ ArgoCD على cluster مبني بـ kubeadm.'],
        ['End-to-End Enterprise AWS Environment Provisioning using Terraform and Ansible', 'بيئة AWS كاملة بـ Terraform و configuration بـ Ansible و AWS SSM.'],
        ['Enterprise Docker Infrastructure Security, Vulnerability Scanning & Isolation', 'تأمين Docker وعزل الـ containers وفحص الثغرات بـ Trivy.'],
        ['Enterprise Google Kubernetes Engine (GKE) Application Orchestration & Monitoring', 'نشر ومراقبة التطبيقات على GKE بـ Helm و Cloud Logging و Cloud Monitoring.'],
        ['Securing Kubernetes Workloads via Kyverno Policy Enforcement & Observability', 'Policies إجبارية على الـ workloads بـ Kyverno ومتابعتها بـ Policy Reporter.'],
        ['Enterprise Kubernetes Disaster Recovery: Cluster Backup and Restoration via Velero & AWS S3', 'Backup و Restore لـ EKS بـ Velero و S3 و EBS CSI Driver.'],
        ['Enterprise DevSecOps Secrets Management with HashiCorp Vault and Kubernetes', 'إدارة الـ secrets بـ Vault و Vault Agent Injector جوه Kubernetes.'],
        ['Enterprise Kubernetes Service Mesh Architecture with Istio and AWS EKS', 'Istio على EKS: traffic management و zero-trust policies و Kiali و Jaeger.'],
        ['Secure Enterprise Software Delivery Pipeline using Jenkins, SonarQube & Nexus', 'Pipeline DevSecOps: SonarQube quality gates و Trivy و Nexus و deploy على EC2 مع rollback تلقائي.']
      ],
      project: 'Secure Enterprise Software Delivery Pipeline: Jenkins و SonarQube و Trivy و Nexus و deploy على AWS EC2 مع rollback تلقائي لو الـ deployment فشل.',
      cert: '25 مشروع · Portfolio جاهز للإنترفيو' }
  );

})(window.SD);

/* ===== Cohort schedule (mirrors the Facebook schedule post) ===== */
window.SD.schedule = {
  updated: '28 أكتوبر 2026', season: 'دورات الخريف',
  form: 'https://forms.gle/kjwMm7uiCo3PnLcY6',
  running: ['DevOps Engineer · Cycle 26', 'DevOps Engineer · Cycle 27', 'DevOps Engineer · Cycle 28', 'DevOps Workshop · Cycle 11', 'AWS Cloud Professional · Cycle 05', 'Linux System Admin · Cycle 59'],
  /* t: theme · d: start date · st: open | started | soon */
  /* off: true shows "خصم 20% لطلاب سينيور السابقين" (policy: every course, never stacked with the recorded 20%) */
  cohorts: [
    { t: 'dv', id: 'devops-diploma', name: 'DevOps Engineer Diploma', ar: 'دبلومة الديف أوبس إنجنير', cyc: '29', d: '2026-11-06', day: 'الجمعة', time: '10 ص – 4 م', mode: 'مدينة نصر + أونلاين Zoom', by: 'م. جمال محمد', req: 'أساسيات برمجة أو شبكات أو طالب / خريج في المجال', price: 12000, pay: '50% حجز (6000) + 50% بعد 4 أسابيع', perks: ['تسجيل المحاضرات', '2 Mentors للتمارين والتاسكات'], off: true, st: 'open' },
    { t: 'aws', id: 'aws-pro', name: 'AWS Cloud Engineer', ar: 'دبلومة الكلاود إنجنير', cyc: '06', d: '2026-11-30', day: 'الإثنين', time: '8 م – 11 م', mode: 'أونلاين Zoom', by: 'م. جمال محمد', req: 'أساسيات برمجة أو شبكات أو طالب / خريج في المجال التقني', price: 12000, pay: '60% حجز (7200) + 40% بعد 4 أسابيع', perks: ['تجهيز لـ CLF · SAA · SAP', 'تسجيل المحاضرات', 'Mentor للتمارين'], off: true, st: 'open' },
    { t: 'k8s', id: 'kubernetes', name: 'Certified Kubernetes Administrator (CKA)', ar: 'دبلومة الكوبرنيتس المتقدمة + تجهيز CKA', cyc: '01', d: '2026-12-25', day: 'الجمعة أسبوعيًا', time: 'من 9 م', mode: 'أونلاين Zoom', by: 'م. عبدالرحمن أحمد', req: 'معرفة بأساسيات الـ Containerization زي Docker', price: 7000, pay: '60% حجز (4200) + 40% بعد 4 أسابيع', perks: ['تسجيل المحاضرات', 'Mentor للتمارين'], seats: '15 – 20 متدرب', off: true, st: 'open' },
    { t: 'dv', id: 'devops-diploma', name: 'DevOps Engineer Diploma', ar: 'دبلومة الديف أوبس إنجنير', cyc: '30', d: '2027-01-02', day: 'السبت', time: '4 م – 10 م', mode: 'مدينة نصر + أونلاين Zoom', by: 'م. جمال محمد', req: 'أساسيات برمجة أو شبكات أو طالب / خريج في المجال', price: 12000, pay: '50% حجز (6000) + 50% بعد 4 أسابيع', perks: ['تسجيل المحاضرات', '2 Mentors للتمارين والتاسكات'], off: true, st: 'open' },
    { t: 'ws', id: 'devops-workshop', name: 'DevOps Workshop · 25 Projects', ar: 'الوورك شوب المتقدمة · مشاريع فقط', cyc: '12', d: '2027-01-14', day: 'الخميس أسبوعيًا', time: 'من 9 م', mode: 'أونلاين Zoom', by: 'م. جمال محمد', req: 'دراسة أدوات الـ DevOps قبل كده + أساسيات AWS', price: 12000, pay: '60% حجز (7200) + 40% بعد 4 أسابيع', perks: ['تسجيل المحاضرات', 'Mentor للتمارين'], seats: '15 – 20 متدرب', off: true, st: 'open' },
    { t: 'ws', id: 'devops-workshop', name: 'DevOps Workshop · 25 Projects', ar: 'الوورك شوب المتقدمة · مشاريع فقط', cyc: '11', d: '2026-10-13', day: 'الثلاثاء أسبوعيًا', time: 'من 9 م', mode: 'أونلاين Zoom', by: 'م. جمال محمد', req: 'دراسة أدوات الـ DevOps قبل كده + أساسيات AWS', price: 12000, pay: '60% حجز (7200) + 40% بعد 4 أسابيع', perks: ['تسجيل المحاضرات', 'Mentor للتمارين'], seats: '15 – 20 متدرب', off: true, st: 'started' }
  ],
  soon: [
    { t: 'os', id: 'openshift', name: 'OpenShift Platform Engineer · DO180 – DO280', cyc: '06', req: 'معرفة قوية بـ Linux Admin 1', price: 12000, pay: '60% حجز (7200) + 40% بعد 4 أسابيع', mode: 'أونلاين Zoom', by: 'م. جمال محمد', seats: '12 – 15 متدرب', off: true },
    { t: 'lx', id: 'rhcsa', name: 'Linux Redhat Administration I + II', cyc: '60', req: 'مفيش أي متطلبات سابقة', price: 7000, pay: '60% حجز (4200) + 40% بعد 4 أسابيع', mode: 'مدينة نصر + أونلاين Zoom', off: true }
  ],
  /* recorded courses: full recordings of a previous cohort, 20% off */
  recorded: [
    { t: 'dv', id: 'devops-diploma', name: 'DevOps Engineer Diploma', ar: 'المسار الكامل من الصفر', price: 12000 },
    { t: 'aws', id: 'aws-pro', name: 'AWS Cloud Engineer', ar: 'CLF · SAA · SAP', price: 12000 },
    { t: 'ws', id: 'devops-workshop', name: 'DevOps Workshop · 25 Projects', ar: 'مشاريع فقط · للمحترفين', price: 12000 },
    { t: 'k8s', id: 'kubernetes', name: 'Kubernetes · CKA', ar: 'مع تجهيز الاختبار الدولي', price: 7000 },
    { t: 'os', id: 'openshift', name: 'OpenShift · DO180 – DO280', ar: 'مع تجهيز الاختبار الدولي', price: 12000 },
    { t: 'lx', id: 'rhcsa', name: 'Linux Admin I + II', ar: 'من غير أي متطلبات', price: 7000 }
  ]
};
