"""What each blog image shows (see build.py), by the article's slug. The covers that only need a terminal are in covers.json."""
import html
import json
import pathlib
import re


def E(t):
    """An English run inside Arabic."""
    return f'<span class="ltr">{t}</span>'


def term(title, *lines):
    return f'<div class="card"><div class="bar"><i></i><i></i><i></i><b>{title}</b></div><div class="ln">' + '\n'.join(lines) + '</div></div>'


def svg(body, h=340):
    return f'<svg viewBox="0 0 500 {h}" width="500" height="{h}" font-family="JetBrains Mono" font-weight="700" text-anchor="middle">{body}</svg>'


def label(x, y, t, size=21, fill='#1e1e1e', anchor='middle'):
    return f'<text x="{x}" y="{y}" font-size="{size}" fill="{fill}" text-anchor="{anchor}">{t}</text>'


def node(x, y, w, t, hot=False, h=58):
    fill, line, ink = ('#A50000', '#A50000', '#fff') if hot else ('#fff', '#e2dbd9', '#1e1e1e')
    return (f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="14" fill="{fill}" stroke="{line}" stroke-width="2.5"/>'
            + label(x + w / 2, y + h / 2 + 7, t, 20, ink))


def link(x1, y1, x2, y2):
    return f'<line x1="{x1}" y1="{y1}" x2="{x2}" y2="{y2}" stroke="#A50000" stroke-width="3.5" stroke-dasharray="2 9" stroke-linecap="round"/>'


P, OK = '<span class="p">$</span> ', '<span class="g">✓</span> '

LOOP = svg(
    '<path d="M250 150C200 70 160 50 120 50a100 100 0 0 0 0 200c40 0 80-20 130-100" fill="none" stroke="#A50000" stroke-width="46"/>'
    '<path d="M250 150c50-80 90-100 130-100a100 100 0 0 1 0 200c-40 0-80-20-130-100" fill="none" stroke="#1e1e1e" stroke-width="46"/>'
    + label(128, 163, 'DEV', 38, '#A50000') + label(372, 163, 'OPS', 38)
    + label(120, 315, 'code · build · test', 19, '#5d5757') + label(380, 315, 'deploy · monitor', 19, '#5d5757'))

STAIRS = svg(''.join(
    f'<rect x="{12 + i * 160}" y="{230 - i * 90}" width="150" height="{100 + i * 90}" rx="16" fill="{c}" stroke="#A50000" stroke-width="2.5"/>'
    + label(87 + i * 160, 270 - i * 90, t, 24, f)
    for i, (t, c, f) in enumerate([('Junior', '#fff', '#A50000'), ('Mid', '#f3d9d8', '#7d0a0a'), ('Senior', '#A50000', '#fff')])))

PATH = svg(node(150, 2, 200, 'Browser') + link(250, 64, 250, 90) + node(150, 94, 200, 'DNS') + link(250, 156, 250, 182)
           + node(115, 186, 270, 'Load Balancer', True) + link(210, 250, 120, 282) + link(290, 250, 380, 282)
           + node(20, 286, 200, 'app :8080') + node(280, 286, 200, 'app :8080'), 350)


def _node_box(i, x):
    pods = ''.join(f'<rect x="{x + 16 + (j % 2) * 58}" y="{198 + (j // 2) * 54}" width="50" height="44" rx="11" fill="{"#A50000" if (i + j) % 3 else "#dfb6b5"}"/>' for j in range(4))
    return (link(250, 90, x + 70, 146) + f'<rect x="{x}" y="150" width="140" height="164" rx="18" fill="#f7f2f1" stroke="#e2dbd9" stroke-width="2"/>'
            + label(x + 70, 182, f'node-{i + 1}', 18, '#5d5757') + pods)


CLUSTER = svg('<rect x="4" y="4" width="492" height="332" rx="26" fill="#fff" stroke="#e2dbd9" stroke-width="2.5"/>'
              + node(110, 28, 280, 'control plane', True) + ''.join(_node_box(i, x) for i, x in enumerate((24, 180, 336))))

_ROW = 'border-radius:17px;box-shadow:0 10px 24px rgba(30,30,30,.06);display:flex;justify-content:space-between;align-items:center;padding:14px 22px;font:700 24px JetBrains Mono;'
STAGES = '<div style="display:grid;gap:13px">' + ''.join(
    f'<div class="card" style="{_ROW}{s}"><span>{t}</span><span style="color:{c}">{v}</span></div>' for t, v, c, s in [
        ('build', '✓ 41s', '#1b7a3d', ''), ('test', '✓ 1m 12s', '#1b7a3d', ''), ('scan', '✓ 0 critical', '#1b7a3d', ''),
        ('deploy staging', '✓ healthy', '#1b7a3d', ''), ('deploy prod', '→ running', '#fff', 'background:#A50000;border-color:#A50000;color:#fff')]) + '</div>'

_LINE = 'M30 226 80 214l50 8 50-14 50 6 45-18 45-70 35-72 35 10 25 60 35 78'
CHART = ('<div class="card"><div class="bar"><i></i><i></i><i></i><b>error rate</b></div>' + svg(
    ''.join(f'<line x1="30" x2="470" y1="{y}" y2="{y}" stroke="#f0eae8" stroke-width="2"/>' for y in (50, 170, 230))
    + '<line x1="30" x2="470" y1="110" y2="110" stroke="#e3262d" stroke-width="3" stroke-dasharray="10 8"/>' + label(40, 98, 'alert: 5%', 18, '#e3262d', 'start')
    + f'<path d="{_LINE}V260H30Z" fill="rgba(165,0,0,.10)"/><path d="{_LINE}" fill="none" stroke="#A50000" stroke-width="5" stroke-linejoin="round"/>'
    + '<circle cx="355" cy="54" r="10" fill="#e3262d"/>', 270) + '</div>')

SYNC = svg(node(20, 20, 200, 'git commit') + node(280, 20, 200, 'CI build') + link(224, 49, 276, 49) + link(380, 82, 380, 132) + node(280, 136, 200, 'config repo')
           + link(276, 165, 224, 165) + node(20, 136, 200, 'Argo CD', True) + link(120, 198, 120, 248) + node(20, 252, 460, 'Kubernetes: Synced · Healthy'), 320)

QA = ('<div style="display:grid;gap:18px;direction:rtl;font:800 27px/1.5 Cairo">'
      '<div class="card" style="padding:20px 26px;margin-left:56px">الـ pod حالته <span class="mono" style="font-size:24px">Pending</span>، تعمل إيه؟</div>'
      '<div class="card" style="padding:20px 26px;margin-right:56px;background:#A50000;border-color:#A50000;color:#fff">أقرا الـ Events الأول<br><span class="mono" style="font-size:22px">kubectl describe pod</span></div>'
      '<div class="card" style="padding:20px 26px;margin-left:56px">ولو مفيش موارد كفاية؟</div></div>')

PERM = ('<div class="row">' + ''.join(f'<div class="box{o}"><b>{a}</b><small>{b}</small></div>' for a, b, o in [('rwx', 'owner', ' on'), ('r-x', 'group', ''), ('---', 'others', '')])
        + '</div><div class="row" style="margin:14px 0 18px">' + ''.join(f'<div class="box"><b>{n}</b></div>' for n in '750') + '</div>'
        + '<div class="card"><div class="ln">' + P + 'chmod 750 deploy.sh\n' + P + 'chown ali:devops deploy.sh</div></div>')

AWSGRID = '<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:18px">' + ''.join(
    f'<div class="box" style="padding:24px 4px"><img src="../icons/{i}.svg" style="height:66px;display:block;margin:0 auto 10px"><small>{t}</small></div>'
    for i, t in [('aws-iam', 'IAM'), ('aws-vpc', 'VPC'), ('aws-ec2', 'EC2'), ('aws-s3', 'S3'), ('aws-aurora', 'Aurora'), ('aws-cloudwatch', 'CloudWatch')]) + '</div>'

ROADMAP = '<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:14px">' + ''.join(
    f'<div class="box{" on" if i == 7 else ""}" style="padding:16px 8px"><small>{i + 1}. {t}</small></div>'
    for i, t in enumerate(['Linux', 'Git', 'Docker', 'CI/CD', 'Cloud', 'Terraform', 'Kubernetes', 'GitOps'])) + '</div>'

BUDGET = ('<div class="row"><div class="box on" style="padding:34px 8px"><b style="font-size:62px">99.9%</b><small>SLO · 30 days</small></div></div>'
          '<div class="row" style="margin-top:16px"><div class="box"><b>0.1%</b><small>error budget</small></div><div class="box"><b>43m</b><small>per 30 days</small></div></div>')

SIZES = svg('<rect x="20" y="20" width="200" height="290" rx="20" fill="#f1e4e3" stroke="#dfc9c7" stroke-width="2.5"/>' + label(120, 175, '1.2GB', 42, '#7d0a0a')
            + link(240, 262, 300, 262) + '<rect x="320" y="216" width="150" height="94" rx="18" fill="#A50000"/>' + label(395, 276, '60MB', 36, '#fff'))

OIDC = svg(node(120, 10, 260, 'GitHub Actions') + link(250, 72, 250, 124) + label(270, 106, 'OIDC token', 18, '#5d5757', 'start') + node(120, 128, 260, 'AWS STS', True)
           + link(250, 190, 250, 242) + label(270, 224, 'temporary keys', 18, '#5d5757', 'start') + node(120, 246, 260, 'IAM role'), 310)

_PRICE = [('21', 'weeks'), ('154', 'hours'), ('6', 'projects'), ('?', 'EGP / hour')]
PRICE = '<div style="display:grid;grid-template-columns:repeat(2,1fr);gap:18px">' + ''.join(
    f'<div class="box{" on" if i == 3 else ""}" style="padding:30px 8px"><b style="font-size:56px">{n}</b><small>{t}</small></div>' for i, (n, t) in enumerate(_PRICE)) + '</div>'

FORK = svg(node(130, 10, 240, 'Linux + Networking') + link(190, 74, 120, 122) + link(310, 74, 380, 122)
           + node(10, 126, 220, 'DevOps', True, 74) + node(270, 126, 220, 'AWS Cloud', False, 74)
           + label(120, 236, 'Docker · K8s · CI/CD', 17, '#5d5757') + label(380, 236, 'VPC · EC2 · IAM', 17, '#5d5757'), 260)

CHECKS = '<div style="display:grid;gap:15px;direction:rtl">' + ''.join(
    f'<div class="card" style="padding:17px 24px;font:800 27px/1.5 Cairo;display:flex;gap:16px;align-items:center{s}"><span style="color:{c}">{m}</span>{t}</div>' for m, c, t, s in [
        ('✓', '#1b7a3d', 'تطبيق كل أسبوع', ''), ('✓', '#1b7a3d', 'حد بيراجع اللابات', ''), ('✓', '#1b7a3d', 'مشاريع على ' + E('GitHub'), ''),
        ('✗', '#fff', '"وظيفة مضمونة"', ';background:#A50000;border-color:#A50000;color:#fff')]) + '</div>'

COVERS = {
    'what-is-devops': dict(tag='DevOps', h1=f'يعني إيه<br><em>{E("DevOps")}</em>؟', icons=['linux', 'git', 'docker', 'kubernetes', 'terraform'], vis=LOOP),
    'devops-engineer-career': dict(tag='Career', h1=f'مهندس <em>{E("DevOps")}</em><br>بيعمل إيه؟', vis=STAIRS, icons=['linux', 'docker', 'jenkins', 'terraform', 'kubernetes']),
    'devops-interview-questions': dict(tag='Interview', h1=f'<em>25</em> سؤال<br>إنترفيو {E("DevOps")}', vis=QA, icons=['linux', 'git', 'docker', 'kubernetes', 'terraform']),
    'linux-commands-for-devops': dict(
        tag='Linux', h1=f'أوامر <em>{E("Linux")}</em><br>لمهندس {E("DevOps")}', icons=['linux'],
        vis=term('server', P + 'systemctl status nginx', '<span class="g">● active (running)</span>', P + 'ss -tulpn | grep :80', P + 'df -h /',
                 '<span class="m">/dev/sda1  </span><span class="r">97%</span>', P + 'journalctl -u nginx')),
    'linux-file-permissions': dict(tag='Linux', h1=f'صلاحيات ملفات<br><em>{E("Linux")}</em>', icons=['linux'], vis=PERM),
    'bash-scripting-tutorial': dict(
        tag='Bash', h1=f'درس<br><em>{E("Bash Scripting")}</em>', icons=['linux'],
        vis=term('backup.sh', '<span class="m">#!/usr/bin/env bash</span>', '<span class="p">set</span> -euo pipefail', '', 'tar -czf "$file" "$src"',
                 'find "$dest" -mtime +7 \\', '  -delete', '<span class="g">log "OK"</span>')),
    'git-tutorial': dict(
        tag='Git', h1=f'شرح <em>{E("Git")}</em><br>و {E("GitHub")}', icons=['git', 'github'],
        vis=term('myapp', P + 'git switch -c feature/login', P + 'git add -p', P + 'git commit -m "Add login"', P + 'git push -u origin HEAD',
                 OK + 'pull request opened', OK + 'checks passed')),
    'networking-for-devops': dict(tag='Networking', h1=f'أساسيات <em>الشبكات</em><br>لمهندس {E("DevOps")}', vis=PATH, icons=['linux', 'docker', 'amazonwebservices']),
    'docker-tutorial': dict(
        tag='Docker', h1=f'شرح <em>{E("Docker")}</em><br>للمبتدئين', icons=['docker'],
        vis=term('Dockerfile', '<span class="p">FROM</span> python:3.13-slim', '<span class="p">WORKDIR</span> /app', '<span class="p">COPY</span> requirements.txt .',
                 '<span class="p">RUN</span> pip install -r ...', '<span class="p">COPY</span> . .', '<span class="p">USER</span> appuser')),
    'docker-compose-tutorial': dict(
        tag='Docker', h1=f'درس<br><em>{E("Docker Compose")}</em>', icons=['docker'],
        vis=term('docker compose up -d', OK + 'network  app_default', OK + 'volume   pgdata', OK + 'db       <span class="g">healthy</span>',
                 OK + 'cache    <span class="g">started</span>', OK + 'api      <span class="g">started</span>')),
    'kubernetes-tutorial': dict(tag='Kubernetes', h1=f'شرح <em>{E("Kubernetes")}</em><br>للمبتدئين', icons=['kubernetes', 'docker', 'helm'], vis=CLUSTER),
    'kubernetes-crashloopbackoff': dict(
        tag='Kubernetes', h1=f'حل مشكلة<br><em style="font-size:53px">{E("CrashLoopBackOff")}</em>', icons=['kubernetes'],
        vis=term('kubectl get pods', '<span class="m">NAME    READY  RESTARTS</span>', 'web-1   <span class="g">1/1</span>    0', 'web-2   <span class="r">0/1</span>    14', '',
                 P + 'kubectl logs web-2 \\', '    --previous', '<span class="r">DATABASE_URL is not set</span>')),
    'ci-cd-explained': dict(tag='CI/CD', h1=f'يعني إيه<br><em>{E("CI/CD")}</em>؟', vis=STAGES, icons=['jenkins', 'githubactions', 'docker']),
    'jenkins-pipeline-tutorial': dict(
        tag='CI/CD', h1=f'درس<br><em>{E("Jenkins Pipeline")}</em>', icons=['jenkins', 'docker'],
        vis=term('Jenkinsfile', '<span class="p">pipeline</span> {', "  agent { label 'docker' }", '  <span class="p">stages</span> {', "    stage('Build')  <span class=\"g\">✓</span>",
                 "    stage('Verify') <span class=\"g\">✓</span>", "    stage('Deploy') <span class=\"p\">→</span>", '}}')),
    'github-actions-tutorial': dict(
        tag='CI/CD', h1=f'درس<br><em>{E("GitHub Actions")}</em>', icons=['githubactions', 'github', 'docker'],
        vis=term('.github/workflows/ci.yml', '<span class="p">on:</span> pull_request', '<span class="p">jobs:</span>', '  <span class="p">test:</span>',
                 '    runs-on: ubuntu-latest', '    steps:', '      - run: pytest -q  <span class="g">✓</span>')),
    'terraform-tutorial': dict(
        tag='Terraform', h1=f'شرح <em>{E("Terraform")}</em><br>على {E("AWS")}', icons=['terraform', 'amazonwebservices'],
        vis=term('terraform plan', '<span class="g">+</span> aws_security_group.web', '<span class="g">+</span> aws_instance.web', '',
                 '<b>Plan:</b> <span class="g">2 to add</span>,', '0 to change, 0 to destroy', P + 'terraform apply tfplan')),
    'ansible-tutorial': dict(
        tag='Ansible', h1=f'شرح <em>{E("Ansible")}</em><br>بـ {E("playbook")} كامل', icons=['ansible', 'linux'],
        vis=term('ansible-playbook web.yml', '<span class="p">TASK</span> [Install nginx]', '<span class="g">ok:</span> [web1]', '<span class="g">ok:</span> [web2]',
                 '<span class="p">TASK</span> [Deploy site config]', '<span style="color:#a8640a">changed:</span> [web1]', '<span class="m">failed=0</span>')),
    'aws-for-devops': dict(tag='AWS', h1=f'أهم خدمات <em>{E("AWS")}</em><br>لمهندس {E("DevOps")}', icons=['amazonwebservices'], vis=AWSGRID),
    'prometheus-grafana-tutorial': dict(tag='Monitoring', h1=f'شرح <em>{E("Prometheus")}</em><br>و <em>{E("Grafana")}</em>', icons=['prometheus', 'grafana'], vis=CHART),
    'argocd-gitops-tutorial': dict(tag='GitOps', h1=f'شرح {E("GitOps")}<br>و <em>{E("ArgoCD")}</em>', icons=['argocd', 'git', 'kubernetes'], vis=SYNC),
    # before choosing a course
    'devops-course-price-egypt': dict(tag='Career', h1=f'كورس <em>{E("DevOps")}</em><br>بكام في مصر؟', vis=PRICE, icons=['linux', 'docker', 'kubernetes', 'jenkins', 'terraform']),
    'devops-or-aws-first': dict(tag='Career', h1=f'أبدأ <em>{E("DevOps")}</em><br>ولا <em>{E("AWS")}</em>؟', vis=FORK, icons=['kubernetes', 'jenkins', 'amazonwebservices']),
    'how-to-choose-devops-course': dict(tag='Career', h1=f'إزاي تختار<br>كورس <em>{E("DevOps")}</em>؟', vis=CHECKS, icons=['linux', 'docker', 'kubernetes', 'ansible', 'terraform']),
    'devops-without-programming': dict(
        tag='Career', h1=f'<em>{E("DevOps")}</em><br>محتاج برمجة؟', icons=['linux', 'docker', 'ansible'],
        vis=term('check-disk.sh', 'limit=85', 'used=$(df / | ...)', '', '<span class="p">if</span> [ $used -ge $limit ]', '<span class="p">then</span>', '  echo <span class="r">"Disk is full"</span>', '<span class="p">fi</span>')),
    # the six short articles
    'devops-roadmap-2027': dict(tag='Career', h1=f'<em>{E("Roadmap")}</em><br>الـ {E("DevOps")} في 2027', icons=['linux', 'git', 'docker', 'terraform', 'kubernetes'], vis=ROADMAP),
    'docker-image-size': dict(tag='Docker', h1=f'صغّر الـ<br><em>{E("Docker image")}</em>', icons=['docker'], vis=SIZES),
    'k8s-probes': dict(
        tag='Kubernetes', h1=f'<em>{E("Liveness")}</em> ولا<br><em>{E("Readiness")}</em>؟', icons=['kubernetes'],
        vis=term('probes', '<span class="p">readinessProbe</span>', '  fail → <b>no traffic</b>', '', '<span class="p">livenessProbe</span>', '  fail → <span class="r">restart</span>')),
    'terraform-state': dict(
        tag='Terraform', h1=f'<em>{E("Terraform state")}</em><br>ليه {E("remote")} ومقفول؟', icons=['terraform', 'aws-s3'],
        vis=term('backend "s3"', 'bucket  = "tfstate"', 'encrypt = <span class="g">true</span>', 'use_lockfile = <span class="g">true</span>', '',
                 '<span class="r">Error:</span> state is locked', '<span class="m">Who: ali@laptop</span>')),
    'sre-slo': dict(tag='SRE', h1=f'<em>{E("SLO")}</em><br>بلغة بسيطة', icons=['prometheus', 'grafana'], vis=BUDGET),
    'github-actions-oidc': dict(tag='CI/CD', h1=f'استخدم <em>{E("OIDC")}</em><br>بدل {E("AWS keys")}', icons=['githubactions', 'aws-iam'], vis=OIDC),
}


def _line(t):
    """One line of a covers.json terminal: ! red, + green, ~ grey, $ a prompt."""
    css = {'!': 'r', '+': 'g', '~': 'm'}.get(t[:1])
    if css:
        return f'<span class="{css}">{html.escape(t[1:])}</span>'
    return P + html.escape(t[2:]) if t.startswith('$ ') else html.escape(t)


def _h1(t):
    """"{x}" is the red part, " / " starts a new line, and English runs keep their own direction."""
    t = re.sub(r"[A-Za-z0-9][A-Za-z0-9 .·&/+_'()-]*[A-Za-z0-9)]|[A-Za-z0-9]", lambda m: E(html.escape(m[0])), t.replace(' / ', '\n'))
    return t.replace('\n', '<br>').replace('{', '<em>').replace('}', '</em>')


for _slug, _c in json.loads((pathlib.Path(__file__).parent / 'covers.json').read_text(encoding='utf8')).items():
    COVERS[_slug] = dict(tag=_c['tag'], h1=_h1(_c['h1']), icons=_c['icons'], vis=term(html.escape(_c['term'][0]), *map(_line, _c['term'][1:])))

DIAGRAMS = {
    'what-is-devops': dict(h='دورة حياة DevOps', steps=[
        ('Plan و Code', 'الكود في Git ويتراجع'), ('Build', 'تحويل الكود لـ image'), ('Test', 'اختبارات وفحص أمان'),
        ('Deploy', 'نشر من غير خطوات يدوية'), ('Operate', 'تشغيل وتكبير'), ('Monitor', 'أرقام وتنبيهات ترجع لأول خطوة')]),
    'devops-engineer-career': dict(h='من Junior لـ Senior', cols=[
        ('Junior', ['Linux و Git', 'Docker', 'يفهم pipeline', 'يقرا اللوجز']), ('Mid-level', ['يبني pipeline', 'Terraform', 'Kubernetes', 'يحل الأعطال']),
        ('Senior', ['!يصمم البنية', '!التكلفة والأمان', '!يقود وقت العطل', '!يعلّم الفريق'])]),
    'devops-interview-questions': dict(h='إزاي تجاوب على سؤال troubleshooting', steps=[
        ('الأعراض', 'إيه اللي حاصل بالظبط؟'), ('الفرضية', 'أقرب سبب محتمل'), ('الفحص', 'أمر يثبت أو ينفي'),
        ('السبب', 'اللي الفحص أثبته'), ('الحل', 'المستخدم الأول'), ('المنع', 'alert أو اختبار جديد')]),
    'linux-commands-for-devops': dict(h='الموقع مش بيفتح؟ امشي بالترتيب', steps=[
        ('الـ service', E('systemctl status')), ('الـ port', E('ss -tulpn')), ('الرد المحلي', E('curl -I localhost')),
        ('القرص', E('df -h')), ('اللوجز', E('journalctl -u nginx'))]),
    'linux-file-permissions': dict(h=f'اقرا {E("-rwxr-x---")} في ثانية', cols=[
        ('المالك', ['!' + E('rwx'), 'يقرا ويعدّل وينفذ', E('4 + 2 + 1 = 7')]), ('الجروب', ['!' + E('r-x'), 'يقرا وينفذ', E('4 + 0 + 1 = 5')]),
        ('الباقي', ['!' + E('---'), 'مفيش صلاحية', E('0 + 0 + 0 = 0')])]),
    'bash-scripting-tutorial': dict(h=f'خطوات {E("backup.sh")}', steps=[
        ('اتأكد', 'الفولدر موجود؟'), ('اضغط', 'tar باسم وتاريخ'), ('اختبر', 'الـ archive بيتقرا؟'),
        ('نضّف', 'امسح الأقدم من 7 أيام'), ('سجّل', 'OK أو FAILED في اللوج')]),
    'git-tutorial': dict(h='ملفك فين دلوقتي؟', steps=[
        ('Working directory', 'بتعدّل هنا'), ('Staging area', 'بعد git add'), ('Local repo', 'بعد git commit'), ('Remote', 'بعد git push')]),
    'networking-for-devops': dict(h='رحلة الطلب', steps=[
        ('المتصفح', 'بيكتب اسم الموقع'), ('DNS', 'الاسم بقى IP'), ('TCP و TLS', 'اتصال مشفر على 443'),
        ('Load balancer', 'يختار سيرفر سليم'), ('التطبيق', 'يجهّز الرد'), ('الداتابيز', 'شبكة داخلية بس')]),
    'docker-tutorial': dict(h='VM ولا container؟', cols=[
        ('Virtual Machine', ['التطبيق', 'المكتبات', '!نظام تشغيل كامل<small>لكل VM</small>', 'Hypervisor', 'السيرفر']),
        ('Container', ['التطبيق', 'المكتبات', '!Docker Engine<small>من غير نظام تشغيل لكل واحد</small>', 'kernel مشترك', 'السيرفر'])]),
    'docker-compose-tutorial': dict(h='تلات services على شبكة واحدة', cols=[
        ('api', ['الكود بتاعك', E('build: .'), '!port 8000<small>مفتوح لجهازك</small>']),
        ('db', ['PostgreSQL', E('volume: pgdata'), 'port 5432<small>داخلي بس</small>']),
        ('cache', ['Redis', 'من غير volume', 'port 6379<small>داخلي بس</small>'])]),
    'kubernetes-tutorial': dict(h='جوه الـ Kubernetes cluster', cols=[
        ('Control plane', ['!API server<small>الباب الوحيد</small>', 'etcd<small>حالة الـ cluster</small>', 'Scheduler<small>يختار الـ node</small>', 'Controllers<small>يقرّبوا الواقع من المطلوب</small>']),
        ('Worker nodes', ['!kubelet<small>ينفذ على الـ node</small>', 'Container runtime<small>يشغّل الـ containers</small>', 'Pods<small>تطبيقاتك</small>', 'Networking<small>يوصّل الـ Services</small>'])]),
    'kubernetes-crashloopbackoff': dict(h='تشخيص CrashLoopBackOff', steps=[
        ('get pods', 'عدد الـ restarts'), ('describe', 'الـ exit code والـ Events'), (E('logs --previous'), 'لوج اللي وقع'),
        ('السبب', 'إعداد، ذاكرة، probe، أو أمر'), ('الحل', 'rollback الأول لو production')]),
    'ci-cd-explained': dict(h='من الـ commit للـ production', steps=[
        ('Commit', 'push أو pull request'), ('Build', 'image واحدة'), ('Test و Scan', 'اختبارات وثغرات'),
        ('Staging', 'نفس الـ image'), ('موافقة', 'في Continuous Delivery'), ('Production', 'نشر تدريجي ومراقبة')]),
    'jenkins-pipeline-tutorial': dict(h='Jenkins بيوزّع الشغل', cols=[
        ('Git', ['الكود', 'Jenkinsfile', 'المراجعة', 'webhook']), ('Controller', ['الواجهة', 'الجدولة', 'الـ credentials', 'من غير builds']),
        ('Agents', ['!Build', '!Tests', '!Scan', '!Deploy'])]),
    'github-actions-tutorial': dict(h='هيكل GitHub Actions', steps=[
        ('Event', 'push أو pull request'), ('Workflow', 'ملف YAML'), ('Jobs', 'بالتوازي أو بالترتيب'), ('Runner', 'جهاز مؤقت لكل job'), ('Steps', 'run أو uses')]),
    'terraform-tutorial': dict(h='دورة عمل Terraform', steps=[
        ('اكتب', f'ملفات {E(".tf")}'), ('init', 'تنزيل الـ provider'), ('plan', 'اقرا اللي هيحصل'), ('apply', 'تنفيذ بعد الموافقة'), ('state', 'سجل الموارد الحقيقية')]),
    'ansible-tutorial': dict(h='جهاز واحد بيدير الكل', cols=[
        ('Control node', ['Inventory', 'Playbook', 'Roles', '!SSH']), ('مجموعة web', ['web1', 'web2', 'Nginx', '!من غير agent']), ('مجموعة db', ['db1', 'PostgreSQL', 'Vault secrets', '!من غير agent'])]),
    'aws-for-devops': dict(h='بنية تطبيق ويب على AWS', cols=[
        ('الدخول', ['Route 53<small>اسم الدومين</small>', '!ALB<small>public subnets</small>', 'HTTPS بس']),
        ('التطبيق', ['!ECS أو EKS<small>private subnets</small>', 'نسختين أو أكتر', 'في منطقتين (AZ)']),
        ('البيانات', ['!RDS<small>Multi-AZ</small>', 'S3<small>ملفات و backups</small>', 'CloudWatch<small>لوجز وتنبيهات</small>'])]),
    'prometheus-grafana-tutorial': dict(h='رحلة الرقم من السيرفر لحد التنبيه', cols=[
        ('المصدر', ['Node exporter', 'تطبيقك', f'صفحة {E("/metrics")}']), ('Prometheus', ['!يسحب كل 15 ثانية', '!يخزن الأرقام', '!يفحص قواعد التنبيه']),
        ('النتيجة', ['Grafana<small>رسومات</small>', 'Alertmanager<small>Slack أو إيميل</small>'])]),
    'argocd-gitops-tutorial': dict(h='مسار GitOps', steps=[
        ('الكود', 'commit جديد'), ('CI', 'يبني ويرفع الـ image'), ('Config repo', 'رقم الـ image الجديد'), ('ArgoCD', 'يلاحظ الفرق'), ('Kubernetes', 'يتحدث بالتدريج')]),
    'devops-course-price-egypt': dict(h='قارن بين أي كورسين في 4 خطوات', steps=[
        ('سعر الساعة', 'السعر على عدد الساعات'), ('التطبيق', 'كام ساعة بإيدك؟'), ('المراجعة', 'مين بيبص على شغلك؟'), ('المشاريع', 'هتطلع بإيه على GitHub؟')]),
    'devops-or-aws-first': dict(h='المشترك والمختلف', cols=[
        ('DevOps', ['Docker و Kubernetes', 'Jenkins و ArgoCD', 'Ansible', 'Prometheus']),
        ('مشترك', ['!Linux', '!الشبكات', '!Infrastructure as Code', '!الأمان']),
        ('AWS Cloud', ['VPC و IAM', 'EC2 و RDS', 'Lambda', 'CloudFormation'])]),
    'how-to-choose-devops-course': dict(h='تلات حاجات تفرق الكورس الكويس', cols=[
        ('تطبيق', ['!لاب كل أسبوع', 'على جهازك', 'وعلى cloud حقيقي']), ('مراجعة', ['!mentor يشوف شغلك', 'رد على أسئلتك', 'امتحانات']),
        ('مشاريع', ['!على GitHub بتاعك', 'تقدر تشرحها', 'تتحط في الـ CV'])]),
    'devops-without-programming': dict(h='تبدأ منين على حسب خلفيتك؟', cols=[
        ('مبرمج', ['!Linux', 'الشبكات', 'Docker']), ('شبكات أو دعم فني', ['!Bash', 'Git', 'Docker']),
        ('مجال مختلف', ['!أساسيات الشبكات', 'Linux', 'Bash'])]),
}
