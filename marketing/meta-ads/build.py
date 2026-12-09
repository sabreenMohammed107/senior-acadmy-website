"""Builds the 9 Meta ad designs (4x5 feed + 9x16 story) as HTML and renders them to PNG with headless Chrome.

Style taken from the site (public/assets/css/style.css): light theme (white, cards #fff with #ebe6e4 borders), Senior red #A50000,
bright red #e3262d on black, Cairo 800/900, JetBrains Mono for terminals. Design text: the cycle number only, no dates.

    python marketing/meta-ads/build.py
"""
import pathlib
import random
import subprocess

ROOT = pathlib.Path(__file__).resolve().parent
OUT = ROOT / 'designs'
HTML = ROOT / 'html'
ASSETS = ROOT / 'assets'  # official logo (artifact "Senior Academy Logo"), stray line at the right edge trimmed
CHROME = r'C:\Program Files\Google\Chrome\Application\chrome.exe'
SIZES = {'4x5': (1080, 1350), '9x16': (1080, 1920)}

CSS = """
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800;900&family=JetBrains+Mono:wght@500;700;800&display=block');
*{box-sizing:border-box;margin:0;padding:0}
html,body{width:%(w)spx;height:%(h)spx}
body{font-family:Cairo,sans-serif;direction:rtl;overflow:hidden;position:relative;display:flex;flex-direction:column;padding:%(pt)spx 84px %(pb)spx}
.mono{font-family:'JetBrains Mono',monospace}
.dark{background:#0e0e10;color:#f4f2f1}
.light{background:#fff;color:#1e1e1e}
.red{background:#A50000;color:#fff}
.bg{position:absolute;inset:0;z-index:-1;pointer-events:none}
.dark .bg{background:radial-gradient(900px 700px at 12%% 92%%,rgba(165,0,0,.42),transparent 60%%),radial-gradient(700px 500px at 95%% 5%%,rgba(227,38,45,.14),transparent 60%%)}
.dark .bg::after,.red .bg::after{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.045) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.045) 1px,transparent 1px);background-size:60px 60px;-webkit-mask-image:radial-gradient(circle at 50%% 45%%,#000 20%%,transparent 75%%)}
.light .bg{background:radial-gradient(800px 600px at 8%% 95%%,rgba(165,0,0,.09),transparent 60%%),linear-gradient(180deg,#fff,#f7f4f3)}
.red .bg{background:radial-gradient(900px 700px at 90%% 0%%,rgba(255,255,255,.14),transparent 60%%),radial-gradient(800px 600px at 0%% 100%%,rgba(0,0,0,.35),transparent 60%%)}
.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}
.logo img{height:78px;display:block}
.logo.box{background:#fff;border-radius:20px;padding:16px 22px}
.logo.box img{height:64px}
.cyc{font:800 34px 'JetBrains Mono',monospace;direction:ltr;padding:12px 28px;border-radius:99px;background:#A50000;color:#fff;letter-spacing:.02em}
.dark .cyc{background:#e3262d}
.red .cyc{background:#fff;color:#A50000}
.mid{flex:1;display:flex;flex-direction:column;justify-content:center;gap:%(gap)spx}
.tag{font:700 28px 'JetBrains Mono',monospace;direction:ltr;text-align:right;letter-spacing:.12em;text-transform:uppercase;color:#A50000}
.dark .tag{color:#ff6b70}.red .tag{color:#ffd3d4}
h1{font-weight:900;font-size:%(h1)spx;line-height:1.14;letter-spacing:-.01em}
h1 em{font-style:normal;color:#A50000}
.dark h1 em{color:#e3262d}
.red h1 em{color:#0e0e10}
h1 .lt{direction:ltr;unicode-bidi:isolate;display:inline-block}
.sub .lt{direction:ltr;unicode-bidi:isolate;display:inline-block}
.sub{font-weight:700;font-size:44px;margin-top:20px;opacity:.82}
.foot{margin-top:26px;display:flex;justify-content:space-between;align-items:center;gap:24px}
.btn{background:#A50000;color:#fff;border-radius:18px;padding:18px 40px;font:800 36px Cairo,sans-serif}
.dark .btn{background:#e3262d}
.red .btn{background:#fff;color:#A50000}
.url{font:700 28px 'JetBrains Mono',monospace;direction:ltr;opacity:.72}
/* terminal card, as in the site's hero reel */
.term{background:#17171b;border:1px solid rgba(255,255,255,.1);border-radius:24px;overflow:hidden;direction:ltr;text-align:left;box-shadow:0 40px 90px rgba(0,0,0,.35);color:#d8d4d4}
.term .bar{display:flex;align-items:center;gap:12px;padding:20px 26px;border-bottom:1px solid rgba(255,255,255,.08)}
.term .bar i{width:16px;height:16px;border-radius:50%%;background:#3a3a42;display:block}
.term .bar i:first-child{background:#e3262d}
.term .bar b{margin-left:14px;font:700 22px 'JetBrains Mono',monospace;color:#8f8b8b;letter-spacing:.08em}
.term pre{font:500 29px/1.75 'JetBrains Mono',monospace;padding:26px 32px;white-space:pre}
.g{color:#46d17a}.r{color:#ff5a5f}.m{color:#77737a}.w{color:#fff;font-weight:700}
.tabs{display:flex;border-top:1px solid rgba(255,255,255,.08)}
.tabs span{flex:1;text-align:center;padding:18px 4px;font:700 23px 'JetBrains Mono',monospace;color:#8f8b8b}
.tabs .on{background:#A50000;color:#fff}
/* stat tiles */
.tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;direction:ltr}
.tile{border-radius:24px;padding:34px 20px;text-align:center;background:#0e0e10;color:#fff}
.tile b{display:block;font:800 92px/1 'JetBrains Mono',monospace;color:#e3262d}
.tile span{display:block;margin-top:16px;font:700 27px 'JetBrains Mono',monospace;letter-spacing:.06em;color:#d8d4d4}
.red .tile{background:#fff;color:#1e1e1e}.red .tile b{color:#A50000}.red .tile span{color:#3e3e3e}
.tile.k b{font-size:64px;line-height:92px}
/* certificates */
.certs{display:flex;align-items:center;direction:ltr;justify-content:center}
.cert{width:236px;height:236px;border-radius:50%%;display:grid;place-content:center;text-align:center;border:3px solid rgba(255,255,255,.16);background:#17171b}
.cert b{font:800 64px 'JetBrains Mono',monospace;color:#fff}
.cert span{font:700 22px 'JetBrains Mono',monospace;color:#a9a5a5;letter-spacing:.06em}
.cert.top{background:#A50000;border-color:#e3262d}.cert.top span{color:#ffd3d4}
.link{width:70px;height:4px;background:linear-gradient(90deg,rgba(255,255,255,.2),#e3262d)}
/* multi-region */
.regions{display:grid;grid-template-columns:1fr 120px 1fr;align-items:center;direction:ltr}
.reg{border-radius:24px;padding:28px;background:#fff;border:2px solid #ebe6e4;box-shadow:0 24px 60px rgba(0,0,0,.08)}
.reg h4{font:800 28px 'JetBrains Mono',monospace;color:#1e1e1e;display:flex;justify-content:space-between;align-items:center}
.reg h4 i{font-style:normal;font-size:22px;padding:4px 14px;border-radius:99px;background:#e8f8ee;color:#16843f}
.reg.down{border:2px dashed #e3262d;background:#fff6f6}.reg.down h4 i{background:#ffe1e2;color:#A50000}
.reg div{margin-top:18px;display:flex;flex-direction:column;gap:12px}
.reg div span{font:700 24px 'JetBrains Mono',monospace;padding:12px 16px;border-radius:12px;background:#f7f4f3;color:#3e3e3e}
.reg.down div span{opacity:.45}
.tgw{text-align:center;font:800 20px 'JetBrains Mono',monospace;color:#A50000}
.tgw::before{content:"";display:block;height:4px;background:#A50000;margin-bottom:12px;border-radius:2px}
/* big number */
.big{direction:ltr;display:flex;align-items:flex-end;gap:28px}
.big b{font:800 300px/0.8 'JetBrains Mono',monospace;color:#fff;letter-spacing:-.04em}
.big span{font:800 44px/1.2 'JetBrains Mono',monospace;color:#ffd3d4;padding-bottom:20px}
/* repos */
.repo{display:flex;justify-content:space-between;padding:20px 32px;border-top:1px solid rgba(255,255,255,.07);font:600 28px 'JetBrains Mono',monospace}
.repo em{font-style:normal;color:#8f8b8b;font-size:22px}
.grid{display:grid;grid-template-columns:repeat(26,1fr);gap:7px;padding:26px 32px;border-top:1px solid rgba(255,255,255,.07)}
.grid i{aspect-ratio:1;border-radius:4px;background:#26262d}
.grid i.a{background:#5c1416}.grid i.b{background:#A50000}.grid i.c{background:#e3262d}
/* pipeline */
.pipe{direction:ltr;display:flex;flex-direction:column;gap:14px}
.step{display:flex;align-items:center;gap:22px;padding:16px 28px;border-radius:18px;background:#0e0e10;color:#fff;font:700 32px 'JetBrains Mono',monospace}
.step i{font-style:normal;width:44px;height:44px;border-radius:50%%;display:grid;place-items:center;background:#1d3b28;color:#46d17a;font-size:26px}
.step em{font-style:normal;margin-left:auto;color:#8f8b8b;font-size:24px}
.step.rb{background:#A50000}.step.rb i{background:#fff;color:#A50000}.step.rb em{color:#ffd3d4}
/* big course name + DevOps tool icons (devicon, MIT) */
.course{font:900 %(course)spx/1.08 Cairo,sans-serif;direction:ltr;text-align:right;color:#A50000;letter-spacing:-.01em}
.icons{display:grid;grid-template-columns:repeat(7,1fr);gap:16px;direction:ltr}
.icons span{height:%(ico)spx;border-radius:20px;background:#fff;border:2px solid #ebe6e4;display:grid;place-items:center;box-shadow:0 14px 34px rgba(30,30,30,.06)}
.icons img{height:%(icoimg)spx;max-width:80%%;display:block}
/* light theme: every card light too, red stays the accent */
.light .term{background:#fff;border:2px solid #ebe6e4;color:#3e3e3e;box-shadow:0 30px 70px rgba(30,30,30,.10)}
.light .term .bar{background:#faf8f7;border-bottom:2px solid #f0ebe9}
.light .term .bar i{background:#ddd8d6}.light .term .bar i:first-child{background:#e3262d}
.light .g{color:#16843f}.light .r{color:#A50000}.light .m{color:#9a9595}.light .w{color:#1e1e1e}
.light .tabs{border-top:2px solid #f0ebe9}.light .tabs .on{background:#A50000;color:#fff}
.light .tile{background:#fff;color:#1e1e1e;border:2px solid #ebe6e4;box-shadow:0 24px 60px rgba(30,30,30,.08)}
.light .tile b{color:#A50000}.light .tile span{color:#3e3e3e}
.light .cert{background:#fff;border:3px solid #ebe6e4;box-shadow:0 24px 60px rgba(30,30,30,.08)}
.light .cert b{color:#1e1e1e}.light .cert span{color:#8f8b8b}
.light .cert.top{background:#A50000;border-color:#A50000}.light .cert.top b{color:#fff}.light .cert.top span{color:#ffd3d4}
.light .link{background:linear-gradient(90deg,#ebe6e4,#A50000)}
.light .big b{color:#A50000}.light .big span{color:#1e1e1e}
.light .repo{border-top:2px solid #f0ebe9;color:#1e1e1e}
.light .grid{border-top:2px solid #f0ebe9}
.light .grid i{background:#f0ebe9}.light .grid i.a{background:#f5c6c7}.light .grid i.b{background:#e06b6f}.light .grid i.c{background:#A50000}
.light .step{background:#fff;color:#1e1e1e;border:2px solid #ebe6e4}
.light .step i{background:#e8f8ee;color:#16843f}
.light .step.rb{background:#A50000;color:#fff;border-color:#A50000}.light .step.rb i{background:#fff;color:#A50000}.light .step.rb em{color:#ffd3d4}
/* AWS designs: AWS orange on the cards and on the word AWS */
.aws .aw{color:#FF9900}
.aws .cert{border-color:#FF9900}.aws .cert.top{background:#FF9900;border-color:#FF9900}.aws .cert.top span{color:#fff}
.aws .link{background:linear-gradient(90deg,#ffd9a3,#FF9900)}
.aws .term{border-color:#FF9900}.aws .term .bar{background:#FF9900;border-bottom-color:#FF9900}
.aws .term .bar b{color:#fff}.aws .term .bar i{background:rgba(255,255,255,.55)}.aws .term .bar i:first-child{background:#fff}
.aws .reg{border-color:#FF9900}.aws .reg h4 i{background:#fff1dc;color:#b86e00}
.aws .reg.down{border-color:#FF9900;background:#fff8ee}
.aws .tgw{color:#d97f00}.aws .tgw::before{background:#FF9900}
/* Workshop designs: the site's workshop look (lime #c6ff3d, ink #111114 borders, hard offset shadows) */
.ws .term{border:2px solid #111114;box-shadow:8px 8px 0 #c6ff3d}
.ws .term .bar{background:#c6ff3d;border-bottom:2px solid #111114}.ws .term .bar b{color:#111114}
.ws .term .bar i{background:#111114}.ws .term .bar i:first-child{background:#e3262d}
.ws .repo{border-top:2px solid #ecebe6}.ws .grid{border-top:2px solid #ecebe6}
.ws .grid i{background:#f0f0ea}.ws .grid i.a{background:#e6ffb0}.ws .grid i.b{background:#c6ff3d}.ws .grid i.c{background:#7cae00}
.ws .step{border:2px solid #111114;box-shadow:5px 5px 0 #c6ff3d}
.ws .step i{background:#c6ff3d;color:#111114}
.ws .step.rb{background:#111114;border-color:#111114;color:#fff;box-shadow:5px 5px 0 #A50000}.ws .step.rb i{background:#c6ff3d;color:#111114}.ws .step.rb em{color:#c6ff3d}
.ws .big{background:#c6ff3d;border:2px solid #111114;border-radius:28px;padding:40px 44px;box-shadow:10px 10px 0 #111114;align-self:flex-start}
.ws .big b{color:#111114}.ws .big span{color:#111114}
.ws .icons span{border:2px solid #111114;box-shadow:4px 4px 0 #c6ff3d}
"""


COURSES = {'dv': 'DevOps Engineer Diploma', 'aws': '<span class="aw">AWS</span> Cloud Engineer', 'ws': 'DevOps Workshop'}
# icons: devicon (MIT) for DevOps tools, Iconify "logos" set (CC0) for AWS services
ICONS = {
    'dv': ['linux', 'git', 'docker', 'kubernetes', 'jenkins', 'terraform', 'ansible'],
    'aws': ['aws-ec2', 'aws-s3', 'aws-vpc', 'aws-iam', 'aws-aurora', 'aws-lambda', 'aws-cloudwatch'],
    'ws': ['kubernetes', 'docker', 'jenkins', 'argocd', 'helm', 'terraform', 'prometheus'],
}


def icons(course):
    return '<div class="icons">' + ''.join(
        f'<span><img src="{(ASSETS / "icons" / f"{n}-original.svg").as_uri()}" alt="{n}"></span>' for n in ICONS[course]) + '</div>'


def term(title, body, tabs=None):
    t = f'<div class="term"><div class="bar"><i></i><i></i><i></i><b>{title}</b></div><pre>{body}</pre>'
    if tabs:
        t += '<div class="tabs">' + ''.join(f'<span class="{"on" if n == tabs[1] else ""}">{n}</span>' for n in tabs[0]) + '</div>'
    return t + '</div>'


def tiles(items):
    return '<div class="tiles">' + ''.join(f'<div class="tile{" k" if len(n) > 2 else ""}"><b>{n}</b><span>{l}</span></div>' for n, l in items) + '</div>'


random.seed(7)
GRID = ''.join(f'<i class="{random.choice(["", "", "a", "a", "b", "c"])}"></i>' for _ in range(26 * 3))
PIPE_TABS = (['Code', 'Build', 'Ship', 'Run', 'Observe'], 'Ship')

ADS = [
    # ---- DevOps Engineer · Cycle 30
    dict(id='dv-1', theme='light', cyc='Cycle 30', tag='DevOps Engineer Diploma',
         h1='اتعلم <em class="lt">DevOps</em><br>زي ما بيتشغّل<br>في الشركات',
         visual=term('PIPELINE', '<span class="r">$</span> git push origin main\n<span class="m">remote: triggering pipeline #30</span>\n<span class="g">✓</span> build  <span class="g">✓</span> test  <span class="g">✓</span> scan\n<span class="g">✓</span> <span class="w">deploy → kubernetes</span>', PIPE_TABS)),
    dict(id='dv-2', theme='light', cyc='Cycle 30', tag='DevOps Engineer Diploma',
         h1='<em>6</em> مشاريع.<br>إنترفيو نهائي.<br>شهادة موثقة.',
         visual=tiles([('06', 'PROJECTS'), ('21', 'WEEKS'), ('1:1', 'INTERVIEW')])),
    dict(id='dv-3', theme='light', cyc='Cycle 30', tag='DevOps Engineer Diploma',
         h1='مش هتذاكر<br>لوحدك.', sub='محاضر + <span class="lt">2 Mentors</span> معاك لحد الإنترفيو',
         visual=tiles([('LIVE', 'WEEKLY'), ('2', 'MENTORS'), ('1:1', 'MOCK INTERVIEW')])),
    # ---- AWS Cloud · Cycle 06
    dict(id='aws-1', theme='light', cyc='Cycle 06', tag='Professional AWS Cloud Engineer',
         h1='من <em class="lt">Associate</em><br>لـ <span class="lt">Professional</span><br>على <span class="lt aw">AWS</span>',
         visual='<div class="certs"><div class="cert"><b>CLF</b><span>PRACTITIONER</span></div><i class="link"></i><div class="cert"><b>SAA</b><span>ASSOCIATE</span></div><i class="link"></i><div class="cert top"><b>SAP</b><span>PROFESSIONAL</span></div></div>'),
    dict(id='aws-2', theme='light', cyc='Cycle 06', tag='Professional AWS Cloud Engineer',
         h1='20 محاضرة.<br><em class="lt">20 Lab</em> عملي.',
         visual=term('AWS LAB 07 / 20', '<span class="r">$</span> aws ec2 create-vpc --cidr 10.0.0.0/16\n<span class="g">✓</span> <span class="w">vpc-0a3f created</span>\n<span class="r">$</span> terraform apply -auto-approve\n<span class="g">✓</span> <span class="w">Apply complete! 14 added</span>')),
    dict(id='aws-3', theme='light', cyc='Cycle 06', tag='Capstone · Multi-Region',
         h1='صمّم بيئة<br><em class="lt">Enterprise</em><br>على <span class="lt aw">AWS</span>',
         visual='<div class="regions"><div class="reg down"><h4>us-east-1<i>DOWN</i></h4><div><span>VPC</span><span>Aurora</span></div></div><div class="tgw">TRANSIT<br>GATEWAY</div><div class="reg"><h4>eu-west-1<i>LIVE</i></h4><div><span>VPC</span><span>Aurora Global</span></div></div></div>'),
    # ---- DevOps Workshop · Cycle 12
    dict(id='ws-1', theme='light', cyc='Cycle 12', tag='DevOps Workshop · Advanced',
         h1='مش للمبتدئين.', sub='للي درس DevOps قبل كده وعايز يشتغل بإيده',
         visual='<div class="big"><b>25</b><span>ENTERPRISE<br>PROJECTS</span></div>'),
    dict(id='ws-2', theme='light', cyc='Cycle 12', tag='DevOps Workshop · Advanced',
         h1='25 مشروع على<br><em class="lt">GitHub</em> بتاعك',
         visual='<div class="term"><div class="bar"><i></i><i></i><i></i><b>github.com/you</b></div>'
                + ''.join(f'<div class="repo"><span>{n}</span><em>{t}</em></div>' for n, t in [
                    ('secure-jenkins-pipeline', 'CI/CD'), ('k8s-service-mesh', 'Kubernetes'),
                    ('gitops-argocd', 'GitOps')])
                + f'<div class="grid">{GRID}</div></div>'),
    dict(id='ws-3', theme='light', cyc='Cycle 12', tag='DevOps Workshop · Advanced',
         h1='درست <span class="lt">DevOps</span>؟<br><em>طبّق 25 مشروع عليه.</em>',
         visual='<div class="pipe">' + ''.join(f'<div class="step"><i>✓</i>{n}<em>{t}</em></div>' for n, t in [
             ('Jenkins', 'build'), ('SonarQube', 'quality'), ('Trivy', 'scan'), ('AWS EC2', 'deploy')])
                + '<div class="step rb"><i>↺</i>auto-rollback<em>if deploy fails</em></div></div>'),
]


def page(ad, size):
    w, h = SIZES[size]
    story = size == '9x16'
    css = CSS % dict(w=w, h=h, pt=250 if story else 70, pb=330 if story else 70, gap=64 if story else 34,
                     h1=96 if story else 78, course=76 if story else 66, ico=120 if story else 96, icoimg=72 if story else 58)
    light = ad['theme'] == 'light'
    logo_file = 'senior-logo-transparent.png' if light or ad['theme'] == 'red' else 'senior-logo-white.png'
    logo_cls = 'logo box' if ad['theme'] == 'red' else 'logo'
    logo = (ASSETS / logo_file).as_uri()
    sub = f'<p class="sub">{ad["sub"]}</p>' if ad.get('sub') else ''
    return f'''<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8"><style>{css}</style></head>
<body class="{ad['theme']}{' ' + ad['id'].split('-')[0]}"><div class="bg"></div>
<div class="top"><div class="{logo_cls}"><img src="{logo}" alt="Senior Academy"></div><span class="cyc">{ad['cyc']}</span></div>
<div class="mid"><div><p class="course">{COURSES[ad['id'].split('-')[0]]}</p><h1 style="margin-top:{18 if not story else 26}px">{ad['h1']}</h1>{sub}</div>{ad['visual']}{icons(ad['id'].split('-')[0])}</div>
<div class="foot"><span class="btn">احجز مكانك</span><span class="url">seniorsteps.net</span></div>
</body></html>'''


def main():
    OUT.mkdir(exist_ok=True)
    HTML.mkdir(exist_ok=True)
    for ad in ADS:
        for size, (w, h) in SIZES.items():
            src = HTML / f"{ad['id']}-{size}.html"
            src.write_text(page(ad, size), encoding='utf-8')
            png = OUT / f"{ad['id']}-{size}.png"
            subprocess.run([CHROME, '--headless=new', '--disable-gpu', '--hide-scrollbars', '--force-device-scale-factor=1',
                            f'--window-size={w},{h}', '--virtual-time-budget=10000', '--allow-file-access-from-files',
                            f'--screenshot={png}', src.as_uri()], check=True, capture_output=True)
            print('ok', png.name)


if __name__ == '__main__':
    main()
