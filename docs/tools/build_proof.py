"""Build assets/proof.js from the CSV files in content/.

Usage (from the site folder):
    python tools/build_proof.py

What it does:
  * reads content/feedback.csv, hires.csv, gallery.csv, videos.csv (UTF-8, Excel-friendly)
  * checks every row: required columns, files that exist, links that start with http,
    course ids that exist in assets/data.js
  * makes small WebP copies of every image in assets/proof/_thumbs/ (needs Pillow:
    pip install pillow). Without Pillow the page uses the original files.
  * writes assets/proof.js  (window.PROOF), which the pages read.

The site itself stays static: this script only prepares files, it is not needed to run the site.
"""
import csv
import hashlib
import json
import os
import re
import sys
from datetime import date

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
CONTENT = os.path.join(ROOT, 'content')
THUMBS = 'assets/proof/_thumbs'
OUT = os.path.join(ROOT, 'assets', 'proof.js')

try:
    from PIL import Image, ImageOps
except ImportError:  # the site still works, only without thumbnails
    Image = None

warnings = []


def warn(where, msg):
    warnings.append(f'{where}: {msg}')


def read(name):
    path = os.path.join(CONTENT, name)
    if not os.path.exists(path):
        return []
    with open(path, encoding='utf-8-sig', newline='') as f:
        rows = []
        for i, r in enumerate(csv.DictReader(f), start=2):
            r = {k.strip(): (v or '').strip() for k, v in r.items() if k}
            if any(r.values()):
                r['_line'] = f'{name}:{i}'
                rows.append(r)
        return rows


def course_ids():
    with open(os.path.join(ROOT, 'assets', 'data.js'), encoding='utf-8') as f:
        src = f.read()
    return set(re.findall(r"\{\s*id:\s*'([\w-]+)',\s*cat:", src))


COURSES = course_ids()


def check_course(r):
    c = r.get('course', '')
    if c and c not in COURSES:
        warn(r['_line'], f'course "{c}" مش موجود في data.js (الموجود: {", ".join(sorted(COURSES))})')
    return c


def check_url(r, key):
    u = r.get(key, '')
    if u and not u.startswith(('http://', 'https://')):
        warn(r['_line'], f'{key} لازم يبدأ بـ https://')
        return ''
    return u


def thumb(src, width, square=False):
    """Return {t, f, w, h}: t = small copy, f = large copy for the lightbox."""
    abs_src = os.path.join(ROOT, src)
    if not os.path.exists(abs_src):
        return None
    out = {'t': src, 'f': src}
    if Image is None:
        return out
    try:
        im = Image.open(abs_src)
        im = ImageOps.exif_transpose(im).convert('RGB')
    except Exception as e:  # noqa: BLE001
        warnings.append(f'{src}: مش قادر أفتح الصورة ({e})')
        return out
    key = re.sub(r'[^\w-]+', '_', os.path.splitext(src)[0]).strip('_')
    key = f'{key}-{hashlib.md5(src.encode()).hexdigest()[:6]}'
    os.makedirs(os.path.join(ROOT, THUMBS), exist_ok=True)
    mtime = os.path.getmtime(abs_src)

    def make(name, size, sq):
        rel = f'{THUMBS}/{name}'
        dst = os.path.join(ROOT, rel)
        if not os.path.exists(dst) or os.path.getmtime(dst) < mtime:
            img = ImageOps.fit(im, (size, size)) if sq else im.copy()
            if not sq:
                img.thumbnail((size, size * 4))
            img.save(dst, 'WEBP', quality=80, method=6)
        return rel, Image.open(dst).size

    t, (w, h) = make(f'{key}-{width}{"sq" if square else ""}.webp', width, square)
    out.update(t=t, w=w, h=h)
    if not square:
        out['f'], _ = make(f'{key}-1600.webp', 1600, False)
    return out


def image(r, key, width, square=False, required=False):
    src = r.get(key, '').replace('\\', '/').lstrip('/')
    if not src:
        if required:
            warn(r['_line'], f'{key} فاضي')
        return None
    res = thumb(src, width, square)
    if res is None:
        warn(r['_line'], f'الملف {src} مش موجود')
    return res


def num(r, key, lo, hi):
    v = r.get(key, '')
    if not v:
        return None
    try:
        n = int(float(v))
    except ValueError:
        warn(r['_line'], f'{key} لازم يكون رقم')
        return None
    if not lo <= n <= hi:
        warn(r['_line'], f'{key} لازم يكون بين {lo} و {hi}')
        return None
    return n


def date_ok(r, key='date'):
    d = r.get(key, '')
    if d and not re.fullmatch(r'\d{4}(-\d{2}){0,2}', d):
        warn(r['_line'], f'{key} لازم يكون بالشكل 2026-05 أو 2026-05-14')
        return ''
    return d


def clean(d):
    return {k: v for k, v in d.items() if v not in ('', None, [], False)}


FB_TYPES = {'course', 'instructor', 'job', 'general'}
ALBUMS = {'halls', 'labs', 'graduation', 'instructors', 'events', 'corporate', 'mentoring'}


def build():
    feedback = []
    for r in read('feedback.csv'):
        shot = image(r, 'screenshot', 520)
        if not r.get('text') and not shot:
            warn(r['_line'], 'لازم يبقى فيه text أو screenshot')
            continue
        proof = check_url(r, 'proof')
        if not proof:
            warn(r['_line'], 'مفيش proof (لينك الأصل): الرأي هيتعرض من غير علامة التوثيق')
        t = r.get('type') or 'course'
        if t not in FB_TYPES:
            warn(r['_line'], f'type لازم يكون واحد من {", ".join(sorted(FB_TYPES))}')
            t = 'course'
        feedback.append(clean({
            'name': r.get('name'), 'role': r.get('role'), 'course': check_course(r), 'type': t,
            'date': date_ok(r), 'cohort': r.get('cohort'), 'stars': num(r, 'stars', 1, 5),
            'text': r.get('text'), 'shot': shot, 'proof': proof, 'source': (r.get('source') or '').lower(),
            'photo': (image(r, 'photo', 160, True) or {}).get('t'), 'instructor': r.get('instructor'),
            'tags': [x.strip() for x in re.split(r'[;،,]', r.get('tags', '')) if x.strip()],
        }))

    hires = []
    for r in read('hires.csv'):
        if not r.get('company') or not r.get('title'):
            warn(r['_line'], 'title و company مطلوبين')
            continue
        if not r.get('name'):
            warn(r['_line'], 'الاسم فاضي: الكارت هيظهر "خريج" من غير اسم')
        li = check_url(r, 'linkedin')
        if not li:
            warn(r['_line'], 'مفيش linkedin: الكارت هيظهر من غير علامة التوثيق')
        hires.append(clean({
            'name': r.get('name'), 'title': r.get('title'), 'company': r.get('company'), 'course': check_course(r),
            'date': date_ok(r), 'cohort': r.get('cohort'), 'linkedin': li,
            'photo': (image(r, 'photo', 160, True) or {}).get('t'), 'logo': (image(r, 'logo', 120) or {}).get('t'),
            'before': r.get('before'), 'months': num(r, 'months', 0, 60),
            'featured': (r.get('featured') or '').lower() in ('yes', 'y', '1', 'true', 'نعم'),
            'why': r.get('why'), 'journey': r.get('journey'), 'project': r.get('project'),
            'interview': r.get('interview'), 'quote': r.get('quote'),
            'cover': (image(r, 'photo', 640) or {}).get('t') if (r.get('featured') or '').lower() in ('yes', 'y', '1', 'true', 'نعم') else '',
        }))
    hires.sort(key=lambda h: h.get('date', ''), reverse=True)  # newest first, no date last
    hires.sort(key=lambda h: not h.get('featured'))  # stable: featured stories first

    gallery = []
    for r in read('gallery.csv'):
        img = image(r, 'image', 520, required=True)
        if not img:
            continue
        album = r.get('album') or 'halls'
        if album not in ALBUMS:
            warn(r['_line'], f'album لازم يكون واحد من {", ".join(sorted(ALBUMS))}')
            album = 'halls'
        gallery.append(clean({'img': img, 'album': album, 'caption': r.get('caption'), 'date': date_ok(r), 'cohort': r.get('cohort')}))

    videos = []
    for r in read('videos.csv'):
        url = r.get('url', '')
        if not url:
            warn(r['_line'], 'url فاضي')
            continue
        if not url.startswith(('http://', 'https://')) and not os.path.exists(os.path.join(ROOT, url)):
            warn(r['_line'], f'الملف {url} مش موجود')
            continue
        videos.append(clean({'title': r.get('title'), 'name': r.get('name'), 'course': check_course(r), 'url': url,
                             'poster': (image(r, 'poster', 640) or {}).get('t'), 'duration': r.get('duration')}))

    data = {'generated': date.today().isoformat(), 'feedback': feedback, 'hires': hires, 'gallery': gallery, 'videos': videos}
    js = ('/* GENERATED by tools/build_proof.py from content/*.csv. Do not edit by hand: edit the CSVs and run the script. */\n'
          'window.PROOF = ' + json.dumps(data, ensure_ascii=False, indent=1) + ';\n' + BRIDGE)
    with open(OUT, 'w', encoding='utf-8', newline='\n') as f:
        f.write(js)

    print(f'proof.js: {len(feedback)} فيدباك · {len(hires)} وظيفة · {len(gallery)} صورة · {len(videos)} فيديو')
    if Image is None:
        print('ملحوظة: Pillow مش متسطب، فالصور الأصلية هي اللي هتتعرض (pip install pillow).')
    if warnings:
        print(f'\n{len(warnings)} تنبيه:')
        for w in warnings:
            print('  -', w)


# Keeps the other pages (home strip, course pages) reading the same real data.
BRIDGE = r"""
(function () {
  var S = window.SD, P = window.PROOF; if (!S) return;
  var cn = function (id) { var c = (S.courses || []).filter(function (x) { return x.id === id; })[0]; return c ? c.title : (id || ''); };
  S.stories = P.hires.map(function (h) { return { name: h.name || 'خريج من سينيور', to: h.title, co: h.company, track: cn(h.course), course: h.course, img: h.photo || '', url: h.linkedin || '' }; });
  S.hireCos = P.hires.map(function (h) { return h.company; }).filter(function (c, i, a) { return c && a.indexOf(c) === i; });
  S.testimonials = P.feedback.filter(function (f) { return f.text; }).map(function (f) {
    return { name: f.name || 'طالب في سينيور', role: f.role || '', track: cn(f.course), course: f.course, stars: f.stars || 0, verified: !!f.proof, url: f.proof || '', source: f.source || '', text: f.text, img: f.photo || '' };
  });
})();
"""

if __name__ == '__main__':
    build()
    sys.exit(0)
