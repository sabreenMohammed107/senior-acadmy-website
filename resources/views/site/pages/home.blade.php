@extends('site.layout')

@section('content')
@php $prog = collect(setting('home.programs', []))->keyBy('course'); $dv = $courses->firstWhere('slug', 'devops-diploma'); @endphp
<div id="home" data-page="home">

<!-- HERO -->
<section class="hero band">
 <div class="wrap">
  <div class="hero-grid">
   <div>
    <h1><span>{{ setting('hero.title_prefix') }} <bdi class="ltr">{{ setting('hero.title_highlight') }}</bdi></span><span>{{ setting('hero.title_line2') }}</span></h1>
    <p class="slogan" dir="ltr"><span id="heroInf"></span>{{ setting('general.tagline') }}</p>
    <p class="hero-lead">{{ setting('hero.lead') }}</p>
    <div class="hero-cta">
     <a class="btn btn-red" href="{{ setting('hero.cta_primary_url') }}">{{ setting('hero.cta_primary_label') }}</a>
     <a class="btn btn-ghost" href="{{ setting('hero.cta_secondary_url') }}">{{ setting('hero.cta_secondary_label') }}</a>
    </div>
    <div class="hero-facts">
@foreach (stats('home_hero') as $stat)
     <span><b>{{ $stat->value }}</b>{{ $stat->label }}</span>
@endforeach
    </div>
   </div>

   <!-- the opening "video": a self-playing showreel of one deploy -->
   <div class="reel" id="reel" aria-label="فيديو تعريفي: رحلة الكود من الـ terminal للـ production">
    <div class="reel-screen">
     <div class="scene" data-d="5200"><span class="scene-tag">01 · CODE</span>
      <div class="term"><div class="term-bar"><i></i><i></i><i></i></div><div class="term-lines"></div></div>
     </div>
     <div class="scene" data-d="4200"><span class="scene-tag">02 · BUILD</span>
      <div class="pipe" id="pipe"></div>
      <div class="pipe-log"><span>pipeline #1287 · main</span><span>image: checkout-api:1.8.4</span><b>✓ all checks passed · 2m 14s</b></div>
     </div>
     <div class="scene" data-d="4000"><span class="scene-tag">03 · SHIP</span>
      <div class="cluster"><div class="registry"><div class="box" id="regBox"></div>registry</div><div class="nodes" id="nodes"></div></div>
      <div class="hpa">kubectl get hpa checkout-api → replicas <b>3 → 9</b> · cpu <b>71%</b> · rollout <b>complete</b></div>
     </div>
     <div class="scene" data-d="3800"><span class="scene-tag">04 · RUN</span>
      <div class="regions" id="regions"></div>
     </div>
     <div class="scene" data-d="4200"><span class="scene-tag">05 · OBSERVE</span>
      <div class="obs"><div class="kpi"><small>uptime 30d</small><b>99.98%</b></div><div class="kpi"><small>p95 latency</small><b>118ms</b></div><div class="kpi"><small>error rate</small><b>0.03%</b></div></div>
      <div class="graph"><svg viewBox="0 0 400 100" preserveAspectRatio="none"><defs><linearGradient id="ga" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e3262d" stop-opacity=".4"/><stop offset="1" stop-color="#e3262d" stop-opacity="0"/></linearGradient></defs><path class="garea" id="garea"/><path class="gline" id="gline" pathLength="1000"/></svg></div>
     </div>
     <div class="scene brand-scene" data-d="4000" id="brandScene">
      <img src="{{ media_url(setting('general.logo_white')) }}" alt="{{ setting('general.site_name') }}"><span id="brandInf"></span><p dir="ltr">{{ setting('general.tagline') }}</p>
     </div>
    </div>
    <div class="reel-ctl"><button class="reel-pp" aria-label="تشغيل"></button><div class="reel-bar"><i></i></div><span class="reel-tc">00:00</span></div>
    <div class="chaps"><button class="chap">Code</button><button class="chap">Build</button><button class="chap">Ship</button><button class="chap">Run</button><button class="chap">Observe</button><button class="chap">Senior</button></div>
   </div>
  </div>

  <!-- success stories -->
  <div class="stories rail" id="stories" tabindex="0">
   <div class="stories-head"><h2><span class="chip">Success Stories</span>{{ setting('hero.stories_title') }}</h2>
    <div class="rail-btns"><button class="rail-prev" aria-label="السابق"></button><button class="rail-next" aria-label="التالي"></button></div></div>
   <div class="rail-track" id="storyTrack"></div>
  </div>
 </div>
</section>

<!-- COMPANIES WE TRAINED -->
<section class="clients band">
 <div class="wrap clients-row"><h2>{{ setting('hero.clients_title') }}</h2><div class="marquee"><div class="marquee-in" id="marquee"></div></div></div>
</section>

<!-- STATS -->
<section class="redband band" style="padding-block:44px">
 <div class="wrap stats">
@include('site.partials.stats', ['group' => 'home_band'])
 </div>
 <div class="wrap stats stats2">
@include('site.partials.stats', ['group' => 'home_band_2'])
 </div>
</section>

<!-- SCHEDULE -->
@include('site.partials.schedule')

<!-- PROGRAMS: DevOps (flagship) + AWS + DevOps Workshop -->
<section class="band" id="diploma">
 <div class="wrap">
  <div class="sec-head"><div><span class="chip">{{ setting('home.programs_chip') }}</span><h2 style="margin-top:12px">{{ setting('home.programs_title') }}</h2><p>{{ setting('home.programs_intro') }}</p></div></div>

  <!-- 1. DevOps: the flagship (light, infinity loop) -->
  <article class="prog prog-main dvx" id="devopsProg">
   <div class="dvx-bg" aria-hidden="true"><svg viewBox="0 0 600 300"><path d="M300,150 C380,40 560,40 560,150 C560,260 380,260 300,150 C220,40 40,40 40,150 C40,260 220,260 300,150 Z"/></svg></div>
   <div class="dvx-hero">
    <div class="dvx-copy">
     <span class="dvx-tag"><span class="dvx-inf" aria-hidden="true">∞</span>{!! $prog['devops-diploma']['tag'] ?? '' !!}</span>
     <h3 class="prog-name" dir="ltr"><span>DevOps Engineer</span><span>Diploma <em>2026</em></span></h3>
     <p class="dvx-promise">{!! $prog['devops-diploma']['promise'] ?? '' !!}</p>
     <p class="prog-lead">{{ $prog['devops-diploma']['lead'] ?? '' }}</p>
     <div class="dvx-nums" id="incl"></div>
     <div class="prog-cta"><a class="btn btn-red" href="/courses/devops-diploma">{{ $prog['devops-diploma']['cta'] ?? '' }}</a><a class="btn btn-ghost" href="#schedule">المواعيد</a></div>
    </div>
    <div class="dvx-loop" id="dvLoop" aria-label="دورة الـ DevOps وأدوات الدبلومة في كل مرحلة"></div>
   </div>
   <div class="dvx-journey" id="dvJourney"></div>
   <div class="dvx-extra" id="dvExtra"></div>
  </article>

  <!-- 2. Cloud program: AWS spot focus (light sky) -->
  <article class="prog prog-cloud awx" id="cloudProg">
   <div class="awx-sky" aria-hidden="true"><span class="awx-wm" dir="ltr">AWS</span><svg viewBox="0 0 1200 420" preserveAspectRatio="xMidYMid slice"><path class="c1" d="M160 230a70 70 0 0 1 120-50 95 95 0 0 1 180 30 60 60 0 0 1 10 120H170a52 52 0 0 1-10-100z"/><path class="c2" d="M820 120a55 55 0 0 1 95-38 75 75 0 0 1 140 24 48 48 0 0 1 8 95H828a42 42 0 0 1-8-81z"/><path class="c3" d="M560 340a40 40 0 0 1 70-28 55 55 0 0 1 100 18 35 35 0 0 1 6 70H566a30 30 0 0 1-6-60z"/></svg></div>

   <div class="awx-hero">
    <div class="awx-copy">
     <div class="awx-brandrow"><span class="awx-mark" aria-hidden="true"><svg viewBox="0 0 64 44"><path d="M16 36a12 12 0 0 1-2-24 16 16 0 0 1 30-4 11 11 0 0 1 12 11 9 9 0 0 1-4 17z" fill="#232f3e"/><path d="M18 30q14 8 28 0" fill="none" stroke="#ff9900" stroke-width="3.4" stroke-linecap="round"/><path d="M42 27l5 3-5 3" fill="none" stroke="#ff9900" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span class="awx-tag"><i class="awx-live"></i>{!! $prog['aws-pro']['tag'] ?? '' !!}</span></div>
     <h3 class="prog-name" dir="ltr">Professional <em>AWS</em> Cloud Engineer</h3>
     <p class="awx-promise">{!! $prog['aws-pro']['promise'] ?? '' !!}</p>
     <p class="prog-lead">{{ $prog['aws-pro']['lead'] ?? '' }}</p>
     <div class="awx-pillars" id="awsMeta"></div>
     <div class="prog-cta"><a class="btn awx-btn" href="/courses/aws-pro">{{ $prog['aws-pro']['cta'] ?? '' }}</a><a class="btn btn-ghost" href="#schedule">المواعيد</a></div>
    </div>
    <div class="awx-console" id="awsConsole" aria-label="رسم معماري لبيئة AWS بتتبني في البرنامج"></div>
   </div>

   <section class="awx-certs" aria-labelledby="awsCertsH">
    <div class="awx-certs-h"><h4 id="awsCertsH">{!! $prog['aws-pro']['certs_title'] ?? '' !!}</h4><span class="awx-kick">{{ $prog['aws-pro']['certs_kicker'] ?? '' }}</span></div>
    <div class="awx-ladder" id="awsCerts"></div>
   </section>

   <div class="awx-route" id="awsRoute"></div>
  </article>

  <!-- 3. Projects program: professionals only spot focus -->
  <article class="prog prog-ws wsx" id="wsProg">
   <div class="wsx-tape" aria-hidden="true"><div class="wsx-tape-in" dir="ltr"></div></div>

   <div class="wsx-hero">
    <div class="wsx-copy">
     <span class="wsx-tag"><i></i>{!! $prog['devops-workshop']['tag'] ?? '' !!}</span>
     <h3 class="prog-name" dir="ltr"><small>DevOps Advanced Workshop</small><span><em>25</em> Projects</span></h3>
     <p class="wsx-promise">{!! $prog['devops-workshop']['promise'] ?? '' !!}</p>
     <p class="prog-lead">{{ $prog['devops-workshop']['lead'] ?? '' }}</p>
     <div class="wsx-rules" id="wsRules"></div>
     <div class="prog-cta"><a class="btn wsx-btn" href="/courses/devops-workshop">{{ $prog['devops-workshop']['cta'] ?? '' }}</a><a class="btn btn-ghost" href="#schedule">المواعيد</a></div>
    </div>
    <div class="wsx-board" id="wsBoard" aria-label="25 مشروع"></div>
   </div>

   <div class="wsx-lower">
    <section class="wsx-arch-wrap" aria-labelledby="wsArchH">
     <div class="wsx-sh"><span class="wsx-kick" dir="ltr">// the big picture</span><h4 id="wsArchH">{{ $prog['devops-workshop']['arch_title'] ?? '' }}</h4></div>
     <div class="wsx-arch" id="wsArch" dir="ltr"></div>
    </section>
    <div class="wsx-inc" id="wsInc" aria-label="Troubleshooting من سيناريوهات المشاريع"></div>
   </div>

   <div class="wsx-foot" id="wsFoot"></div>
  </article>
</div>
 </div>
</section>


<!-- WHY 13 -->
<section class="band dark" id="why">
 <div class="wrap">
  <div class="sec-head"><div><h2>{{ setting('home.why_title') }}</h2><p>{{ setting('home.why_intro') }}</p></div></div>
  <div class="why why13" id="whyGrid"></div>
 </div>
</section>

<!-- VERIFIED CERTIFICATE -->
<section class="band soft vfx" id="verify">
 <div class="wrap">
  <div class="vfx-head"><h3 class="vfx-more">{{ setting('home.verify_kicker') }}</h3><span class="chip">Stage 19 · Verified Certificate</span><h2>{!! setting('home.verify_title') !!}</h2><p>{{ setting('home.verify_text') }}</p></div>
  <div class="vfx-grid">
   <div class="vfx-cert" aria-hidden="true">
    <div class="vfx-paper">
     <img class="vfx-logo" src="{{ media_url(setting('general.logo_dark')) }}" alt="">
     <small class="vfx-k" dir="ltr">CERTIFICATE OF COMPLETION</small>
     <span class="vfx-to">This is to certify that</span>
     <b class="vfx-name">اسم المتدرب</b>
     <span class="vfx-to" dir="ltr">has successfully completed</span>
     <b class="vfx-prog" dir="ltr">{{ $dv?->title_en }}</b>
     <div class="vfx-foot" dir="ltr">
      <div class="vfx-sig"><em>Gamal Mohammad</em><span>Eng. Gamal Mohammad · Lead Instructor</span></div>
      <span class="vfx-seal" id="vfxSeal"></span>
      <div class="vfx-qr" id="vfxQr"></div>
     </div>
     <code class="vfx-id" dir="ltr">Verification ID · <b>{{ $dv?->verify_id }}</b></code>
    </div>
   </div>
   <div class="vfx-portal" id="vfxPortal">
    <div class="vfx-bar" dir="ltr"><span class="awx-dots"><i></i><i></i><i></i></span><code>senior.academy/verify</code><span class="vfx-lock" id="vfxLock"></span></div>
    <div class="vfx-body">
     <label class="vfx-lbl">رقم التحقق من الشهادة</label>
     <div class="vfx-input" dir="ltr"><span id="vfxType"></span><i class="vfx-caret"></i><button type="button" tabindex="-1">تحقق</button></div>
     <div class="vfx-ok"><span id="vfxOkIc"></span><div><b>شهادة صحيحة وموثقة</b><small>{{ $dv?->title_en }} · {{ setting('general.site_name') }}</small></div></div>
     <ol class="vfx-file" id="vlist"></ol>
     <p class="vfx-note">مثال توضيحي لشكل ملف المتدرب اللي الشركة بتشوفه.</p>
    </div>
   </div>
  </div>
  <div class="vfx-steps" id="vfxSteps"></div>
 </div>
</section>

<!-- VIDEOS -->
<section class="band" id="videos">
 <div class="wrap">
  <div class="sec-head"><div><h2>{{ setting('home.videos_title') }}</h2><p>{{ setting('home.videos_text') }}</p></div></div>
  <div class="vids" id="vids"></div>
 </div>
</section>

<!-- GALLERY -->
<section class="band soft" id="gallery">
 <div class="wrap">
  <div class="sec-head"><div><h2>{{ setting('home.gallery_title') }}</h2><p>{{ setting('home.gallery_text') }}</p></div></div>
  <div class="chips gal-tabs" id="galTabs"></div>
  <div class="gal" id="gal"></div>
 </div>
</section>



<!-- CONTACT -->
<section class="band dark" id="contact">
 <div class="wrap">
  <div class="sec-head"><div><h2>{{ setting('contact.section_title') }}</h2><p>{{ setting('contact.section_text') }}</p></div><a class="btn btn-red" id="waBig" target="_blank" rel="noopener">احجز على واتساب</a></div>
  <div class="contact-grid" id="contactGrid"></div>
 </div>
</section>

<!-- CTA -->
<section class="band redband">
 <div class="wrap">
  <div class="sec-head" style="margin-bottom:26px"><h2>{{ setting('home.next_title') }}</h2></div>
  <div class="cta" id="cta"></div>
 </div>
</section>

</div>
@endsection

@push('scripts')
@verbatim
<script>
{
const { ic, infinity, esc, courseRow, storyCard, tCard, clientLogos, rail, showreel, modal } = UI;
const D = SD;
const $ = s => document.querySelector(s);

$('#heroInf').innerHTML = infinity('sm');
$('#brandInf').innerHTML = infinity();
document.querySelectorAll('.rail-prev').forEach(b => b.innerHTML = ic('arrow'));
document.querySelectorAll('.rail-next').forEach(b => b.innerHTML = ic('arrow'));

/* reel scenes */
const stages = [['git', 'branch'], ['lint', 'check'], ['test', 'flask'], ['build', 'container'], ['scan', 'shield']];
$('#pipe').innerHTML = stages.map(([n, i], k) => `<div class="stage" style="--i:${k}">${ic(i)}${n}</div>`).join('');
$('#regBox').innerHTML = ic('container');
$('#nodes').innerHTML = [0, 1, 2].map(n => `<div class="node">node-${n + 1}<div class="pods">${[0, 1, 2].map(p => `<i class="pod" style="--i:${n * 3 + p}"></i>`).join('')}</div></div>`).join('');
{
  const R = [['eu-central-1', 30, 35], ['me-south-1', 62, 55], ['us-east-1', 16, 70], ['ap-south-1', 84, 30]];
  const users = [50, 88];
  $('#regions').innerHTML = `<svg viewBox="0 0 100 100" preserveAspectRatio="none">${R.map(([, x, y]) => `<path class="arc" vector-effect="non-scaling-stroke" d="M${users[0]},${users[1]} Q${(x + users[0]) / 2},${Math.min(y, users[1]) - 30} ${x},${y}"/>`).join('')}</svg>` +
    R.map(([n, x, y]) => `<div class="rg" style="left:${x}%;top:${y}%"><span class="dot"></span>${n}</div>`).join('') +
    `<div class="rg" style="left:${users[0]}%;top:${users[1]}%">${ic('users')}<span>12.4k req/s</span></div>`;
}
{
  let s = 7, pts = [];
  for (let i = 0; i <= 40; i++) { s = s * 16807 % 2147483647; const y = 62 - i * .9 + (s % 100) / 6 - (i > 30 ? (i - 30) * 2 : 0); pts.push([i * 10, Math.max(8, y)]); }
  const d = 'M' + pts.map(p => p.join(',')).join(' L');
  $('#gline').setAttribute('d', d);
  $('#garea').setAttribute('d', d + ' L400,100 L0,100 Z');
}
showreel($('#reel'));

/* stories */
$('#storyTrack').innerHTML = D.stories.map(storyCard).join('');
rail($('#stories'), 4200);

/* marquee (duplicated for a seamless loop) */
$('#marquee').innerHTML = clientLogos() + clientLogos();

/* schedule: mirrors the Facebook schedule post (shared renderer in app.js) */
UI.schedule();

/* videos */
const vt = (v, big) => `${v.poster ? `<img class="vposter" src="${esc(v.poster)}" alt="" loading="lazy">` : ''}<span class="vpic">${ic(v.icon)}</span><span class="chip vkind">${esc(v.kind)}</span><span class="vplay"><span>${ic('play')}</span></span><span class="vdur">${esc(v.dur)}</span>${big ? `<h3>${esc(v.title)}</h3>` : ''}`;
$('#vids').innerHTML = `<button class="vthumb vbig" data-v="0">${vt(D.videos[0], 1)}</button>
 <div class="vlist">${D.videos.slice(1).map((v, i) => `<button class="vitem" data-v="${i + 1}"><span class="vthumb">${vt(v)}</span><span><b>${esc(v.title)}</b><small>${esc(v.kind)} · ${esc(v.dur)}</small></span></button>`).join('')}</div>`;
$('#vids').onclick = e => {
  const b = e.target.closest('[data-v]'); if (!b) return;
  const v = D.videos[+b.dataset.v];
  const body = UI.videoPlayer(v.url, v.title, v.poster) || `<div class="vmodal"><div>${infinity()}<b>الفيديو هيتعرض هنا</b><p style="color:#aaa;margin-top:6px">${esc(v.kind)} · ${esc(v.dur)}</p></div></div>`;
  modal(`<h3 style="font-size:22px;font-weight:800;padding-inline-end:40px">${esc(v.title)}</h3>${body}`).querySelector('.modal-box').classList.add(UI.isFb(v.url) ? 'vtall' : 'wide');
  if (v.url) UI.track('video_play', { label: v.title });
};

/* gallery */
const gcats = Object.entries(D.galCats);
const tile = g => `<figure class="gtile" data-cat="${g.cat}">${g.img ? `<img src="${g.img}" alt="${esc(g.title)}" loading="lazy">` : `<span class="gart">${ic(g.icon)}</span>`}<figcaption><b>${esc(g.title)}</b><small>${esc(g.sub)}</small></figcaption></figure>`;
const showGal = k => {
  $('#galTabs').querySelectorAll('.fchip').forEach(x => x.setAttribute('aria-pressed', x.dataset.k === k));
  $('#gal').innerHTML = D.gallery.filter(g => g.cat === k).map(tile).join('');
};
$('#galTabs').innerHTML = gcats.map(([k, v]) => `<button class="fchip" data-k="${k}">${esc(v)} <small>(${D.gallery.filter(g => g.cat === k).length})</small></button>`).join('');
$('#galTabs').onclick = e => { const b = e.target.closest('.fchip'); if (b) showGal(b.dataset.k); };
$('#gal').onclick = e => { const f = e.target.closest('.gtile'); const img = f && f.querySelector('img'); if (img) modal(`<img src="${img.src}" alt="" style="width:100%;border-radius:12px;display:block;margin-top:24px"><p style="margin-top:10px;font-weight:700">${esc(f.querySelector('b').textContent)}</p>`).querySelector('.modal-box').classList.add('wide'); };
showGal('graduation');

/* cta */
$('#cta').innerHTML = PAGE.next.map(([u, i, t, d, a]) => `<a href="${esc(u)}">${ic(i)}<b>${esc(t)}</b><span>${esc(d)}</span><em>${esc(a)} ${ic('arrow')}</em></a>`).join('');

/* ===== enrichment from the official 2026 brochures ===== */
const C = D.contact;
const dv = D.courses.find(c => c.id === 'devops-diploma');
$('#incl').innerHTML = [[19, 'مرحلة تعليمية'], [20, 'محاضرة عملية'], [20, 'Mentor Lab مباشر'], [16, 'Case Study متقدمة'], [1, 'إنترفيو نهائي One to One'], [2, 'امتحان Capstone'], [6, 'مشاريع فاينال'], [2, 'Mentors غير المحاضر']].map(([n, a]) => `<div><b data-n="${n}">${n}</b><span>${esc(a)}</span></div>`).join('');
{
  const pad2 = n => String(n).padStart(2, '0');
  /* the DevOps infinity loop: lifecycle phases + the diploma tools at each one */
  const PH = [
    ['plan', 'PLAN', 'Agile · Lifecycle', 25, 20, 'dev'], ['code', 'CODE', 'Linux · Bash · Python', 7, 50, 'dev'], ['build', 'BUILD', 'Docker · Images', 15, 82, 'dev'], ['test', 'TEST', 'DevSecOps', 38, 75, 'dev'],
    ['release', 'RELEASE', 'Jenkins · ArgoCD', 62, 25, 'ops'], ['deploy', 'DEPLOY', 'K8s · Terraform', 85, 18, 'ops'], ['operate', 'OPERATE', 'Ansible · AWS', 93, 50, 'ops'], ['monitor', 'MONITOR', 'SRE · Monitoring', 75, 80, 'ops']];
  const LP = 'M300,150 C380,40 560,40 560,150 C560,260 380,260 300,150 C220,40 40,40 40,150 C40,260 220,260 300,150 Z';
  $('#dvLoop').innerHTML = `<svg viewBox="0 0 600 300" aria-hidden="true"><defs><linearGradient id="dvg" x1="0" x2="1"><stop offset="0" stop-color="#e3262d"/><stop offset=".5" stop-color="#9E0B0B"/><stop offset="1" stop-color="#1e1e1e"/></linearGradient></defs>
     <path class="lp-base" d="${LP}"/><path class="lp-flow" id="dvPath" d="${LP}" pathLength="1000"/>
     <text x="170" y="162" class="lp-w">DEV</text><text x="430" y="162" class="lp-w">OPS</text>
     <circle r="7" class="lp-dot"><animateMotion dur="7s" repeatCount="indefinite" rotate="auto"><mpath href="#dvPath"/></animateMotion></circle>
     <circle r="5" class="lp-dot2"><animateMotion dur="7s" begin="-3.5s" repeatCount="indefinite"><mpath href="#dvPath"/></animateMotion></circle></svg>
    ${PH.map(([k, t, s, x, y, side]) => `<span class="lp-ph ${side}" data-ph="${k}" style="left:${x}%;top:${y}%" dir="ltr"><b>${t}</b><small>${s}</small></span>`).join('')}
    <span class="lp-core"><img src="${UI.esc(SITE.mark)}" alt="Senior Academy"></span>`;
  /* journey: 19 stages grouped in 4 legs; hovering a stage lights its place on the loop */
  const map = { 1: ['plan'], 2: ['code', 'operate'], 3: ['code'], 4: ['code'], 5: ['build'], 6: ['deploy'], 8: ['deploy'], 9: ['operate'], 10: ['operate', 'deploy'], 11: ['monitor'], 12: ['code'], 13: ['deploy'], 14: ['release'], 15: ['test'], 16: ['release', 'deploy'] };
  /* the parts, titles, goal card and gifts are edited on the course's page in the admin ("قسم الـ Pipeline") */
  const PL = dv.pipeline || {}, N = dv.stages.length, PS = PL.projectsStage || 0;
  let from = 0;
  const legs = (PL.parts && PL.parts.length ? PL.parts : [['Stages', '', N]]).map(([e, a, n]) => { const l = [e, a, from, Math.min(N, from + (+n || 0))]; from = l[3]; return l; });
  legs[legs.length - 1][3] = N; // stages the counts leave out go in the last part
  const short = t => t.replace('Orchestration: ', '').replace(' · GitOps with ArgoCD', ' · ArgoCD').replace('Platform Engineering: ', '').replace('Receiving Your ', '').replace('Final Mentor Labs & ', '');
  let seq = 0;
  const job = (st, i) => { const k = st.exam ? 'exam' : st.self ? 'self' : i === N - 1 ? 'crt' : 'ok';
    return `<a class="pjob ${k}" href="/courses/devops-diploma" data-i="${i + 1}" title="${pad2(i + 1)} · ${esc(st.t)} · ${esc(st.w)}" style="--s:${seq++}"><span class="pst">${k === 'exam' ? ic('award') : k === 'self' ? ic('play') : k === 'crt' ? ic('verified') : ic('check')}</span><b dir="ltr">${esc(short(st.t))}</b><small dir="ltr">${st.exam ? 'exam' : st.self ? 'rec' : pad2(i + 1)}</small>${i + 1 === PS && dv.projects.length ? `<em dir="ltr">P1–P${dv.projects.length}</em>` : ''}</a>`; };
  $('#dvJourney').innerHTML = `<div class="pipe-bar" dir="ltr"><span class="pb-ok">${ic('check')}passed</span><b>${esc(PL.title || 'Pipeline')}</b>${PL.branch ? `<span class="pb-m">${ic('branch')}${esc(PL.branch)}</span>` : ''}<span class="pb-m">${legs.length} Parts - ${N} Stages</span>${PL.hint ? `<span class="pb-hint" dir="rtl">${esc(PL.hint)}</span>` : ''}</div>
    <div class="pipe" dir="ltr">${legs.map(([e, a, f, t], k) => `<div class="pcol" style="--k:${k}"><div class="pch"><small>Part ${k + 1}</small><b>${esc(e)}</b><span dir="rtl">${esc(a)}</span></div><div class="pjobs">${dv.stages.slice(f, t).map((st, j) => job(st, f + j)).join('')}</div></div><span class="parr" aria-hidden="true"></span>`).join('')}
     <div class="pcol pdeploy"><div class="pch"><small>Deploy</small><b>Production</b></div><div class="pdep"><span>${ic('rocket')}</span><b>${esc(PL.goal || '')}</b>${PL.env ? `<small dir="ltr">env: ${esc(PL.env)}</small>` : ''}<i dir="ltr">✓ deployed</i></div></div>
    </div>`;
  { const io = new IntersectionObserver(es => { if (es[0].isIntersecting) { io.disconnect(); $('#dvJourney').classList.add('run'); } }, { rootMargin: '0px 0px -15% 0px' }); io.observe($('#dvJourney')); }
  const loop = $('#dvLoop');
  const lit = i => { loop.classList.toggle('focus', !!i); loop.querySelectorAll('.lp-ph').forEach(p => p.classList.toggle('on', !!i && (map[i] || []).includes(p.dataset.ph))); };
  $('#dvJourney').addEventListener('mouseover', e => { const c = e.target.closest('.pjob[data-i]'); lit(c ? +c.dataset.i : 0); });
  $('#dvJourney').addEventListener('focusin', e => { const c = e.target.closest('.pjob[data-i]'); lit(c ? +c.dataset.i : 0); });
  $('#dvJourney').addEventListener('mouseleave', () => lit(0));
  /* projects + graduation + bonuses */
  $('#dvExtra').innerHTML = `<div class="dvx-proj"><small>${dv.projects.length} مشاريع فاينال${PS ? `<br><em>في المرحلة ${PS}</em>` : ''}</small>${dv.projects.map((p, k) => `<a href="/courses/devops-diploma" class="${k === 5 ? 'sp' : ''}"><span>${ic(p.ic)}</span><b dir="ltr">${esc(p.t)}</b><i dir="ltr">P${k + 1}</i></a>`).join('')}</div>
    <div class="dvx-bon">${(PL.perks || []).map(([i, t]) => `<span>${ic(i)}${esc(t)}</span>`).join('')}</div>`;
}
{
  const pad = n => String(n).padStart(2, '0');
  const incl = arr => arr.map(([n, a, e]) => `<div><b data-n="${n}">${n}</b><span>${esc(a)}</span><small dir="ltr">${esc(e)}</small></div>`).join('');
  /* cloud: AWS spot focus */
  const aws = D.courses.find(c => c.id === 'aws-pro');
  const rm = (aws && aws.roadmap) || []; /* the roadmap can be left empty in the admin */
  {
    /* self-drawn certification badges (hexagon, colored by level) */
    const badge = (lvl, code, c1, c2, sz = '', uid = code) => `<svg class="awx-badge ${sz}" viewBox="0 0 120 132" aria-hidden="true"><defs><linearGradient id="bg-${uid}" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="${c1}"/><stop offset="1" stop-color="${c2}"/></linearGradient></defs>
      <path d="M60 4l50 28v58L60 118 10 90V32z" fill="url(#bg-${uid})"/><path d="M60 14l41 23v48L60 108 19 85V37z" fill="none" stroke="rgba(255,255,255,.55)" stroke-width="1.5"/>
      <text x="60" y="44" text-anchor="middle" class="b-aws">aws</text><path d="M46 50q14 7 28 0" fill="none" stroke="#ff9900" stroke-width="2.6" stroke-linecap="round"/><path d="M71 47l4 3-4 2" fill="none" stroke="#ff9900" stroke-width="2" stroke-linecap="round"/>
      <text x="60" y="66" text-anchor="middle" class="b-cert">CERTIFIED</text><text x="60" y="84" text-anchor="middle" class="b-lvl">${lvl.toUpperCase()}</text>
      <rect x="22" y="104" width="76" height="20" rx="4" fill="#0b1220" stroke="${c1}"/><text x="60" y="118" text-anchor="middle" class="b-code">${code}</text></svg>`;
    const certs = [
      { code: 'CLF-C02', lvl: 'Foundational', name: 'Cloud Practitioner', c: ['#8a97aa', '#3e4a5b'], step: 'الخطوة 1', when: 'Phase 1 · محاضرات 1–12 + Workshop', ex: [['65', 'سؤال'], ['90', 'دقيقة'], ['700', 'نجاح']] },
      { code: 'SAA-C03', lvl: 'Associate', name: 'Solutions Architect – Associate', c: ['#2f9ad8', '#13527f'], step: 'الخطوة 2', when: 'Phase 1 · محاضرات 1–12 + Workshop', ex: [['65', 'سؤال'], ['130', 'دقيقة'], ['720', 'نجاح']] },
      { code: 'SAP-C02', lvl: 'Professional', name: 'Solutions Architect – Professional', c: ['#9b6cff', '#4a249c'], step: 'الخطوة 3 · الهدف الأكبر', when: 'Phase 2 · محاضرات 13–20 + Training Day', ex: [['75', 'سؤال'], ['180', 'دقيقة'], ['750', 'نجاح']] }
    ];
    $('#awsMeta').innerHTML = [['20', 'محاضرة مع المحاضر', 'users'], ['20', 'Lab عملي مع المنتور', 'flask'], ['3', 'امتحانات AWS دولية', 'award'], ['AWS', 'Cases على منصة حقيقية', 'cloud']].map(([n, t, i]) => `<div><span class="awx-pi">${ic(i)}</span><b dir="ltr">${n}</b><span>${t}</span></div>`).join('');
    $('#awsCerts').innerHTML = certs.map((c, k) => `
      <article class="awx-cert l${k + 1}" style="--c1:${c.c[0]};--c2:${c.c[1]};--i:${k}">
       <div class="awx-bwrap">${badge(c.lvl, c.code, c.c[0], c.c[1])}</div>
       <div class="awx-cb"><span class="awx-step">${c.step}</span><b dir="ltr">AWS Certified ${esc(c.name)}</b>
        <div class="awx-ex">${c.ex.map(([n, t]) => `<span><b>${n}</b><small>${t}</small></span>`).join('')}<code dir="ltr">${c.code}</code></div>
        <span class="awx-when">${ic('calendar')}${esc(c.when)}</span></div>
      </article>${k < 2 ? `<span class="awx-up" aria-hidden="true">${ic('arrow')}</span>` : ''}`).join('');
    /* route: 2 lanes, each ends at the exam checkpoint */
    const svc = ['#8c4fff', '#ed7100', '#dd344c', '#ed7100', '#c925d1', '#e7157b', '#dd344c', '#8c4fff', '#01a88d', '#dd344c'];
    const chip = (r, i) => `<a class="awx-chip" href="/courses/aws-pro" style="--sc:${svc[i]}"><i>${pad(i + 1)}</i><span dir="ltr">${esc(r)}</span></a>`;
    const gate = ks => ks.map(k => `<span class="awx-gb">${badge(certs[k].lvl, certs[k].code, certs[k].c[0], certs[k].c[1], 'mini', certs[k].code + '-g')}<bdi dir="ltr">${certs[k].code}</bdi></span>`).join('');
    $('#awsRoute').innerHTML = `<div class="awx-lane p1"><div class="awx-lh"><small dir="ltr">PHASE 1 · L1–12</small><b>الأساسيات و Associate</b></div><div class="awx-chips">${rm.slice(0, 7).map((r, i) => chip(r, i)).join('')}</div><div class="awx-gate"><small>جاهز لامتحان</small>${gate([0, 1])}</div></div>
      <div class="awx-lane p2"><div class="awx-lh"><small dir="ltr">PHASE 2 · L13–20</small><b>Professional + Capstone</b></div><div class="awx-chips">${rm.slice(7).map((r, j) => chip(r, j + 7)).join('')}<a class="awx-chip cap" href="/courses/aws-pro"><i>${ic('rocket')}</i><span dir="ltr">Capstone: Global Enterprise Transformation</span></a></div><div class="awx-gate"><small>جاهز لامتحان</small>${gate([2])}</div></div>
      <div class="awx-prep">${[['award', 'Certification Workshop · محاضرة 12'], ['chart', 'Training Day لـ SAP · محاضرة 19'], ['refresh', 'إعادة حضور مجموعة لاحقة مجانًا للمراجعة'], ['users', 'Mentor ودعم فني من البداية للنهاية']].map(([i, t]) => `<span>${ic(i)}${esc(t)}</span>`).join('')}</div>`;
    /* live architecture console (light) */
    const S = (t, col, cls = '') => `<span class="awx-svc ${cls}" style="--sc:${col}"><i>${t}</i></span>`;
    $('#awsConsole').innerHTML = `<div class="awx-cbar"><span class="awx-dots"><i></i><i></i><i></i></span><code dir="ltr">aws-console · architecture</code><span class="awx-ok" dir="ltr">● healthy</span></div>
     <div class="awx-diagram" dir="ltr">
      <div class="awx-edge">${S('Users', '#6b7a90', 'usr')}<span class="awx-arrow"></span>${S('Route 53', '#8c4fff')}<span class="awx-arrow"></span>${S('CloudFront', '#8c4fff')}<span class="awx-arrow"></span>${S('WAF', '#dd344c')}</div>
      <div class="awx-region"><span class="awx-lbl">AWS Cloud · Region eu-central-1</span>
       <div class="awx-vpc"><span class="awx-lbl">VPC 10.0.0.0/16</span>
        <div class="awx-alb">${S('Application Load Balancer', '#8c4fff', 'wide')}</div>
        <div class="awx-azs">${['a', 'b'].map((z, k) => `<div class="awx-az"><span class="awx-lbl">AZ eu-central-1${z}</span><div class="awx-ec2">${[0, 1, 2].map(n => `<span class="awx-inst${n === 2 ? ' scale' : ''}" style="--d:${k * 3 + n}">EC2</span>`).join('')}</div>${S(k ? 'RDS Standby' : 'RDS Primary', '#c925d1', k ? 'stby' : '')}</div>`).join('')}</div>
       </div>
       <div class="awx-side">${S('S3', '#7aa116')}${S('Lambda', '#ed7100')}${S('DynamoDB', '#c925d1')}${S('CloudWatch', '#e7157b')}</div>
      </div>
      <div class="awx-stat"><span>Auto Scaling <b>4 → 6</b></span><span>Multi-AZ <b>✓</b></span><span>SLA <b>99.99%</b></span></div>
     </div>`;
    const io3 = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io3.unobserve(e.target); } }), { rootMargin: '0px 0px -10% 0px' });
    document.querySelectorAll('#awsCerts, #awsRoute').forEach(x => io3.observe(x));
  }
  /* projects: professionals only */
  const ws = D.courses.find(c => c.id === 'devops-workshop');
  {
    /* which project builds which piece (from the course modules) */
    const T = { 'Git': [4, 8, 16, 17, 25], 'Jenkins': [8, 16, 25], 'GitHub Actions': [8, 16], 'SonarQube': [25], 'Trivy': [19, 25], 'Nexus': [25], 'ArgoCD': [8, 17],
      'Terraform': [7, 15, 18], 'Ansible AWX': [4, 13, 14, 18], 'Helm': [13, 14, 20], 'Docker': [5, 16, 19],
      'Route 53': [3, 12], 'ALB': [7, 15], 'EC2': [3, 12, 13, 15, 18, 25], 'Kubernetes': [6, 13, 14, 17, 21, 22, 23, 24], 'Kyverno': [21], 'Vault': [23], 'Velero': [22], 'Istio': [9, 24],
      'RDS': [3, 7, 15], 'ElastiCache': [15], 'Amazon MQ': [15], 'S3': [3, 22],
      'Prometheus': [9, 14], 'Grafana': [9, 14], 'Kiali': [9, 24], 'Jaeger': [9, 24], 'Zabbix': [2, 11], 'Nagios': [2], 'On-prem': [1, 2, 10, 11], 'OpenShift': [9], 'GKE': [20] };

    document.querySelector('.wsx-tape-in').innerHTML = Array(2).fill(Array(6).fill('<span>⚠ ADVANCED ONLY</span><span>PROFESSIONALS ONLY</span><span>NO BASICS</span><span>25 PROJECTS</span><span>TROUBLESHOOTING</span>').join('')).map(x => `<div>${x}</div>`).join('');
    $('#wsRules').innerHTML = [['x', 'مش للمبتدئين', 'لازم تكون شغال بأدوات DevOps'], ['terminal', 'تطبيق مباشر', 'كل ساعة على terminal'], ['shield', 'Troubleshooting', 'بنكسر ونصلح زي الـ production'], ['briefcase', '25 مشروع Portfolio', 'جاهز للإنترفيو']].map(([i, t, d]) => `<div><span>${ic(i)}</span><b>${t}</b><small>${d}</small></div>`).join('');

    /* the 25-project board */
    $('#wsBoard').innerHTML = `<div class="wsx-bhead" dir="ltr"><span>senior/projects</span><span class="wsx-st">● 25/25 deployed</span></div>
      <div class="wsx-gridw"><div class="wsx-big" aria-hidden="true"><b>25</b><span>PROJECTS</span></div>
      <div class="wsx-grid">${ws.modules.map((m, i) => `<a href="/courses/devops-workshop" class="wsx-cell" style="--i:${i}" data-p="${i + 1}" title="P${pad(i + 1)} · ${esc(m[0])}"><i>${pad(i + 1)}</i></a>`).join('')}</div></div>
      <div class="wsx-bname" id="wsBName" dir="ltr">hover a project ↑</div>`;

    /* troubleshooting incidents, cycling */
    const INC = [
      ['P06 · Kubernetes', 'pod/app-7f9c CrashLoopBackOff', ['kubectl describe pod app-7f9c', 'kubectl logs app-7f9c --previous', 'fix DB host in ConfigMap → rollout restart'], 'pods 3/3 Running'],
      ['P21 · Kyverno', 'admission webhook denied the request', ['kubectl get policyreport -A', 'require-resource-limits violated', 'add limits → re-apply'], 'deployment admitted'],
      ['P22 · Velero + S3', 'namespace "prod" deleted by mistake', ['velero backup get', 'velero restore create --from-backup daily', 'verify PVCs bound (EBS CSI)'], 'prod restored from S3'],
      ['P24 · Istio on EKS', '503 upstream connect error', ['istioctl analyze -n shop', 'kiali: mTLS mismatch on reviews-v2', 'fix PeerAuthentication + DestinationRule'], 'traffic 100% healthy'],
      ['P25 · Jenkins DevSecOps', 'Quality Gate failed · HIGH CVE in image', ['sonar: 3 critical issues', 'trivy image app:1.4 → HIGH: 2', 'patch base image → rebuild → deploy'], 'v1.4.1 live on EC2']
    ];
    $('#wsInc').innerHTML = `<div class="wsx-tbar" dir="ltr"><i></i><i></i><i></i><code>troubleshooting · live incident</code><span class="wsx-sev" id="wsSev">SEV-1</span></div><div class="wsx-incb" id="wsIncB" dir="ltr"></div><div class="wsx-dots" id="wsIncD">${INC.map(() => '<i></i>').join('')}</div>`;
    {
      let k = 0, tm = []; const box = $('#wsIncB'), dots = $('#wsIncD').children, sev = $('#wsSev');
      const run = () => { tm.forEach(clearTimeout); tm = []; const [p, a, steps, ok] = INC[k];
        [...dots].forEach((d, j) => d.classList.toggle('on', j === k)); sev.textContent = 'SEV-1'; sev.className = 'wsx-sev';
        box.innerHTML = `<div class="wsx-l al"><b>● ALERT</b> <span>${esc(p)}</span></div><div class="wsx-l msg">${esc(a)}</div>`;
        steps.forEach((s, j) => tm.push(setTimeout(() => box.insertAdjacentHTML('beforeend', `<div class="wsx-l st"><span>$</span> ${esc(s)}</div>`), 900 + j * 900)));
        tm.push(setTimeout(() => { box.insertAdjacentHTML('beforeend', `<div class="wsx-l ok">✓ RESOLVED · ${esc(ok)}</div>`); sev.textContent = 'RESOLVED'; sev.className = 'wsx-sev ok'; }, 900 + steps.length * 900 + 500));
        tm.push(setTimeout(() => { k = (k + 1) % INC.length; run(); }, 900 + steps.length * 900 + 3200)); };
      const io = new IntersectionObserver(es => { if (es[0].isIntersecting) { io.disconnect(); run(); } }); io.observe(box);
      $('#wsIncD').onclick = e => { const j = [...dots].indexOf(e.target); if (j >= 0) { k = j; run(); } };
    }

    /* compact big architecture */
    const N = (t, cls = '') => `<span class="an ${cls}" data-t="${t}">${t}</span>`;
    const AR = '<span class="aa"></span>';
    $('#wsArch').innerHTML = `
     <div class="ag ci"><span class="al">CI/CD · DevSecOps · GitOps</span><div class="arow">${N('Git')}${AR}${N('Jenkins')}${N('GitHub Actions')}${AR}${N('SonarQube', 'gate')}${AR}${N('Trivy', 'gate')}${AR}${N('Nexus')}${AR}${N('ArgoCD')}</div></div>
     <div class="ag iac"><span class="al">IaC · Config</span><div class="arow">${N('Terraform')}${N('Ansible AWX')}${N('Helm')}${N('Docker')}</div></div>
     <div class="aws"><span class="al">AWS Cloud · VPC</span>
      <div class="arow">${N('Route 53')}${AR}${N('ALB')}${AR}
       <div class="aeks"><span class="al">EKS · Kubernetes</span>
        <div class="arow">${N('Kyverno', 'gate')}${N('Vault', 'sec')}${N('Velero')}${N('EC2')}</div>
        <div class="amesh"><span class="al">Istio service mesh · mTLS</span><div class="arow">${N('Istio', 'mesh')}${AR}${['web', 'orders', 'payments'].map(s => `<span class="svc">${s}</span>`).join('')}</div></div>
       </div></div>
      <div class="arow data">${N('RDS')}${N('ElastiCache')}${N('Amazon MQ')}${N('S3')}</div>
     </div>
     <div class="ag obs2"><span class="al">Observability · more platforms</span><div class="arow">${N('Prometheus')}${N('Grafana')}${N('Kiali')}${N('Jaeger')}${N('Zabbix')}${N('Nagios')}<span class="asep"></span>${N('On-prem')}${N('OpenShift')}${N('GKE')}</div></div>`;

    /* board ↔ architecture */
    const arch = $('#wsArch'), board = $('#wsBoard'), nm = $('#wsBName');
    const lit = n => { arch.classList.toggle('focus', !!n); arch.querySelectorAll('.an').forEach(a => a.classList.toggle('on', !!n && (T[a.dataset.t] || []).includes(n)));
      board.querySelectorAll('.wsx-cell').forEach(c => c.classList.toggle('on', +c.dataset.p === n));
      nm.textContent = n ? `P${pad(n)} · ${ws.modules[n - 1][0]}` : 'hover a project ↑'; };
    const hov = e => { const r = e.target.closest('[data-p]'); if (r) lit(+r.dataset.p); };
    board.addEventListener('mouseover', hov); board.addEventListener('focusin', hov); board.addEventListener('mouseleave', () => lit(0));

    $('#wsFoot').innerHTML = `<div><small>مين يحضر</small>${ws.audience.map(a => `<span>${esc(a)}</span>`).join('')}</div><div><small>المتطلبات</small>${ws.prereq.map(a => `<span>${esc(a)}</span>`).join('')}</div>`;
    const io4 = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io4.unobserve(e.target); } }), { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('#wsBoard, #wsArch').forEach(x => io4.observe(x));
  }
}
$('#whyGrid').innerHTML = D.why13.map(([i, t, d], k) => `<div><span class="wn">${k + 1}</span><span class="wi">${ic(i)}</span><h3>${esc(t)}</h3><p>${esc(d)}</p></div>`).join('');
{
  /* verification portal demo: type the ID → verified → the trainee's file opens */
  $('#vlist').innerHTML = D.verify.map(([i, t, d], k) => `<li style="--k:${k}"><span>${ic(i)}</span><div><b>${esc(t)}</b><p>${esc(d)}</p></div><em>${ic('check')}</em></li>`).join('');
  $('#vfxSeal').innerHTML = ic('verified'); $('#vfxOkIc').innerHTML = ic('check'); $('#vfxLock').innerHTML = ic('lock');
  let q = '', x = 20261;
  for (let r = 0; r < 49; r++) { x = x * 16807 % 2147483647; const row = r / 7 | 0, col = r % 7, eye = (row < 2 && col < 2) || (row < 2 && col > 4) || (row > 4 && col < 2); q += `<i${eye || x % 3 ? ' class="on"' : ''}></i>`; }
  $('#vfxQr').innerHTML = q;
  $('#vfxSteps').innerHTML = [['briefcase', 'الشركة بتاخد الـ ID', 'من الـ CV أو LinkedIn أو الشهادة نفسها.'], ['search', 'تدخل على صفحة التحقق', 'وتكتب الـ Verification ID أو تعمل scan للـ QR.'], ['verified', 'تشوف الملف كامل', 'الحضور، الـ Labs، الامتحانات، تقييم المحاضر، والإنترفيو المسجل.']]
    .map(([i, t, d], k) => `<div><span class="vfx-n">${k + 1}</span><span class="vfx-si">${ic(i)}</span><div><b>${t}</b><p>${d}</p></div></div>`).join('');
  const ID = 'SA-DEVOPS-2026-04817', box = $('#vfxPortal'), out = $('#vfxType');
  const play = () => { box.classList.remove('vfx-on'); out.textContent = ''; let n = 0;
    const t = setInterval(() => { out.textContent = ID.slice(0, ++n); if (n >= ID.length) { clearInterval(t); setTimeout(() => box.classList.add('vfx-on'), 450); } }, 70); };
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) { out.textContent = ID; box.classList.add('vfx-on'); }
  else { const io = new IntersectionObserver(es => { if (es[0].isIntersecting) { io.disconnect(); play(); } }, { threshold: .35 }); io.observe(box); }
}
$('#waBig').href = C.wa;
$('#contactGrid').innerHTML = [
  [C.map, 'pin', C.branch, C.address, ''],
  ['tel:' + C.mobileIntl, 'phone', 'موبايل / حجز', C.mobile, 'ltr'],
  [C.wa, 'wa', 'واتساب مباشر', C.mobileIntl, 'ltr'],
  ['tel:' + C.officeIntl, 'building', 'المكتب', C.office, 'ltr'],
  [C.fb, 'fb', 'فيسبوك', SITE.fbLabel, 'ltr'],
  [C.web, 'globe', 'الموقع', C.webLabel, 'ltr']
].map(([u, i, t, v, d]) => `<a href="${u}"${u.startsWith('http') ? ' target="_blank" rel="noopener"' : ''}><span>${ic(i)}</span><small>${esc(t)}</small><b${d ? ` dir="${d}"` : ''}>${esc(v)}</b></a>`).join('');
/* count-up for the "what's included" numbers */
{
  const io = new IntersectionObserver(es => es.forEach(e => {
    if (!e.isIntersecting) return; io.unobserve(e.target);
    const el = e.target, n = +el.dataset.n, t0 = performance.now();
    const step = now => { const k = Math.min(1, (now - t0) / 900); el.textContent = Math.round(n * (1 - Math.pow(1 - k, 3))); if (k < 1) requestAnimationFrame(step); };
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) requestAnimationFrame(step);
  }), { threshold: .6 });
  document.querySelectorAll('#incl b').forEach(b => io.observe(b));
  const io2 = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io2.unobserve(e.target); } }), { threshold: 0, rootMargin: '0px 0px -12% 0px' });
  document.querySelectorAll('#dtrack, #vlist, #whyGrid').forEach(x => io2.observe(x));
}
}
</script>
@endverbatim
@endpush
