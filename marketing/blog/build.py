"""Draws the blog's images with headless Chrome: a 1200x630 cover for every article and a diagram for the long ones.

Light theme, like the Meta ads: white, Senior red, Cairo 900, JetBrains Mono for code; the article's title and the
logo only. Tool icons: devicon (MIT), Iconify "logos" for the AWS services (CC0).

    python marketing/blog/build.py [slug ...]
"""
import concurrent.futures
import io
import pathlib
import subprocess
import sys
import tempfile

from PIL import Image

from content import COVERS, DIAGRAMS

ROOT = pathlib.Path(__file__).resolve().parent
OUT = ROOT.parents[1] / 'public' / 'assets' / 'blog'
LOGO = (ROOT.parent / 'meta-ads' / 'assets' / 'senior-logo-transparent.png').as_uri()  # the one without the stray line at its edge
CHROME = r'C:\Program Files\Google\Chrome\Application\chrome.exe'

BASE = """
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@600;700;800;900&family=JetBrains+Mono:wght@500;700;800&display=block');
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Cairo,sans-serif;direction:rtl;color:#1e1e1e;position:relative;overflow:hidden}
.mono,.ltr{direction:ltr;unicode-bidi:isolate}
.mono{font-family:'JetBrains Mono',monospace}
"""

COVER = BASE + """
html,body{width:1200px;height:630px}
body{background:radial-gradient(620px 460px at 4% 100%,rgba(165,0,0,.13),transparent 65%),linear-gradient(180deg,#fff,#f7f4f3);padding:48px 56px;display:grid;grid-template-columns:minmax(0,1fr) 500px;grid-template-rows:auto 1fr;gap:0 44px}
.top{grid-column:1/-1;display:flex;justify-content:space-between;align-items:center}
.top img{height:62px}
.tag{font:800 25px 'JetBrains Mono',monospace;direction:ltr;background:#A50000;color:#fff;border-radius:99px;padding:8px 24px}
.tx{align-self:center}
h1{font-weight:900;font-size:64px;line-height:1.28}
h1 em{font-style:normal;color:#A50000}
.icons{display:flex;gap:14px;margin-top:30px}
.icons span{width:78px;height:78px;border-radius:18px;background:#fff;border:2px solid #ebe6e4;display:grid;place-items:center;box-shadow:0 10px 26px rgba(30,30,30,.06)}
.icons img{height:46px;max-width:56px}
.vis{align-self:center;direction:ltr}
.card{background:#fff;border:2px solid #ebe6e4;border-radius:24px;box-shadow:0 26px 60px rgba(30,30,30,.10);overflow:hidden}
.bar{display:flex;gap:9px;align-items:center;padding:16px 22px;border-bottom:2px solid #f1eceb;font:700 18px 'JetBrains Mono',monospace;color:#8f8888}
.bar i{width:13px;height:13px;border-radius:50%;background:#ddd6d4}.bar i:first-child{background:#e3262d}.bar b{margin-left:8px}
.ln{padding:22px 24px;font:500 22px/1.85 'JetBrains Mono',monospace;font-variant-ligatures:none;white-space:pre;color:#2b2b2b}
.ln .p{color:#A50000;font-weight:800}.ln .g{color:#1b7a3d;font-weight:700}.ln .m{color:#9a9391}.ln .r{color:#e3262d;font-weight:700}
.row{display:flex;gap:14px}
.box{flex:1;background:#fff;border:2px solid #ebe6e4;border-radius:18px;padding:18px 10px;text-align:center;box-shadow:0 12px 30px rgba(30,30,30,.07)}
.box b{display:block;font:800 34px 'JetBrains Mono',monospace;color:#A50000}.box small{font:700 18px 'JetBrains Mono',monospace;color:#5d5757}
.box.on{background:#A50000;border-color:#A50000}.box.on b,.box.on small{color:#fff}
"""

DIAGRAM = BASE + """
html{background:#f0f}
html,body{width:1000px}
body{background:linear-gradient(180deg,#fff,#f9f6f5);padding:40px 40px 30px}
h2{font-size:38px;font-weight:900;line-height:1.35;margin-bottom:26px}
.flow{display:grid;grid-template-columns:repeat(3,1fr);gap:26px 46px}
.flow.two{grid-template-columns:repeat(2,1fr)}
.st{position:relative;background:#fff;border:2px solid #ebe6e4;border-radius:22px;padding:22px 20px 20px;box-shadow:0 12px 28px rgba(30,30,30,.06)}
.st .n{display:inline-grid;place-items:center;width:46px;height:46px;border-radius:13px;background:#A50000;color:#fff;font:800 25px 'JetBrains Mono',monospace}
.st b{display:block;font-size:31px;font-weight:900;line-height:1.35;margin-top:10px}
.st p{font-size:25px;font-weight:600;line-height:1.5;color:#4d4747;margin-top:4px}
.st .ar{position:absolute;left:-41px;top:50%;transform:translateY(-50%);width:34px;height:34px}
.cols{display:grid;gap:24px;grid-auto-flow:column;grid-auto-columns:1fr}
.col{border:2px solid #ebe6e4;border-radius:24px;background:#fff;padding:20px;display:flex;flex-direction:column;gap:12px}
.col h3{font-size:31px;font-weight:900;color:#A50000;text-align:center;line-height:1.4}
.col div{border-radius:14px;background:#f5f0ef;padding:13px 12px;text-align:center;font-size:26px;font-weight:700;line-height:1.4}
.col div small{display:block;font-size:22px;font-weight:600;color:#5d5757}
.col div.hot{background:#A50000;color:#fff}.col div.hot small{color:#ffd9da}
.foot{display:flex;justify-content:space-between;align-items:center;margin-top:26px}
.foot img{height:44px}.foot span{font:700 21px 'JetBrains Mono',monospace;color:#8b8482;direction:ltr}
"""
ARROW = '<svg class="ar" viewBox="0 0 34 34" fill="none" stroke="#A50000" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"><path d="M30 17H6M15 7 5 17l10 10"/></svg>'


def icon(name):
    return (ROOT / 'icons' / f'{name}.svg').as_uri()


def icons(names):
    return '<div class="icons">' + ''.join(f'<span><img src="{icon(n)}"></span>' for n in names) + '</div>' if names else ''


def cover(c):
    vis = c['vis'].replace('../icons/', (ROOT / 'icons').as_uri() + '/')
    return (f'<style>{COVER}</style><div class="top"><img src="{LOGO}"><span class="tag">{c["tag"]}</span></div>'
            f'<div class="tx"><h1>{c["h1"]}</h1>{icons(c.get("icons"))}</div><div class="vis">{vis}</div>')


def diagram(d):
    if 'steps' in d:
        per = 2 if len(d['steps']) == 4 else 3
        last = len(d['steps']) - 1
        body = f'<div class="flow{" two" if per == 2 else ""}">' + ''.join(
            f'<div class="st"><span class="n">{i + 1}</span><b>{t}</b><p>{p}</p>{ARROW if i != last and (i + 1) % per else ""}</div>'
            for i, (t, p) in enumerate(d['steps'])) + '</div>'
    else:
        def cell(x):
            return f'<div{" class=hot" if x.startswith("!") else ""}>{x.lstrip("!")}</div>'
        body = '<div class="cols">' + ''.join(
            f'<div class="col"><h3>{t}</h3>' + ''.join(map(cell, items)) + '</div>' for t, items in d['cols']) + '</div>'
    return f'<style>{DIAGRAM}</style><h2>{d["h"]}</h2>{body}<div class="foot"><img src="{LOGO}"><span>seniorsteps.net</span></div>'


def shoot(html, out, w, h, crop=False):
    with tempfile.TemporaryDirectory(dir=ROOT, ignore_cleanup_errors=True) as tmp:
        tmp = pathlib.Path(tmp)
        (tmp / 'p.html').write_text('<!doctype html><html lang="ar" dir="rtl"><meta charset="utf-8"><body>' + html + '</body></html>', encoding='utf8')
        subprocess.run([CHROME, '--headless=new', '--disable-gpu', '--hide-scrollbars', '--allow-file-access-from-files', f'--user-data-dir={tmp / "u"}',
                        f'--window-size={w},{h}', '--virtual-time-budget=8000', f'--screenshot={tmp / "s.png"}', (tmp / 'p.html').as_uri()],
                       check=True, capture_output=True, timeout=120)
        im = Image.open(io.BytesIO((tmp / 's.png').read_bytes())).convert('RGB')
    if crop:  # the page's height is where the magenta behind it starts
        y = next((y for y in range(im.height) if im.getpixel((5, y)) == (255, 0, 255)), im.height)
        im = im.crop((0, 0, im.width, y))
    out.parent.mkdir(parents=True, exist_ok=True)
    im.save(out, 'WEBP', quality=86, method=6)
    print(out.name, im.size, out.stat().st_size // 1024, 'KB')


if __name__ == '__main__':
    only = set(sys.argv[1:])
    jobs = [(cover(c), OUT / f'{s}.webp', 1200, 630) for s, c in COVERS.items() if not only or s in only]
    jobs += [(diagram(d), OUT / 'diagrams' / f'{s}.webp', 1000, 2000, True) for s, d in DIAGRAMS.items() if not only or s in only]
    with concurrent.futures.ThreadPoolExecutor(3) as ex:
        list(ex.map(lambda j: shoot(*j), jobs))
