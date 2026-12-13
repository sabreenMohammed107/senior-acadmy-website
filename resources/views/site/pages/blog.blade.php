@extends('site.layout')

@include('site.partials.blog-style')
@push('head')
@verbatim
<style>
/* tech video library */
.lib-h{display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:16px;margin-bottom:22px}
.lib-h h2{font-size:clamp(26px,3.4vw,36px);font-weight:900;margin-top:10px}
.lib-h p{color:var(--gray);font-size:16px;margin-top:6px;max-width:62ch}
.lib-n{display:flex;gap:22px}
.lib-n div{display:grid}
.lib-n b{font:800 26px var(--mono);color:var(--red);line-height:1.1}
.lib-n span{font-size:13px;color:var(--mut)}
.lib-bar{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:22px}
.lib-find{position:relative;flex:1 1 260px;max-width:380px}
.lib-find .ic{position:absolute;inset-inline-start:14px;top:50%;transform:translateY(-50%);width:19px;height:19px;color:var(--mut);pointer-events:none}
.lib-find input{width:100%;height:46px;border-radius:12px;border:1px solid var(--line);background:var(--soft);font:600 15px Cairo,sans-serif;color:var(--ink);padding-inline:42px 14px}
.lib-find input:focus{outline:2px solid var(--red);outline-offset:1px;background:#fff}
.lib-bar .chips{display:flex;flex-wrap:wrap;gap:8px}
.lib-bar .fchip small{color:var(--mut);font-weight:600}
.lib-bar .fchip[aria-pressed=true]{border-color:var(--red);color:var(--red);background:#fff6f5}
.lib{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px}
@media(max-width:1100px){.lib{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:800px){.lib{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:520px){.lib{grid-template-columns:minmax(0,1fr)}}
.vcard{display:flex;flex-direction:column;text-align:start;border:1px solid var(--line);border-radius:16px;overflow:hidden;background:#fff;padding:0;cursor:pointer;font:inherit;color:inherit;transition:border-color .15s,transform .15s}
.vcard:hover{border-color:var(--red);transform:translateY(-3px)}
.vcard:focus-visible{outline:2px solid var(--red);outline-offset:2px}
.vth{position:relative;aspect-ratio:16/9;display:grid;place-items:center;color:rgba(255,255,255,.88);background:repeating-linear-gradient(135deg,rgba(255,255,255,.035) 0 10px,transparent 10px 20px),linear-gradient(150deg,#26262c,#0e0e10 60%,#5a0000)}
.vth>.ic{width:52px;height:52px;stroke-width:1.3;transition:opacity .15s}
.vth .chip{position:absolute;top:10px;inset-inline-start:10px;direction:ltr}
.vth .vd{position:absolute;bottom:10px;inset-inline-end:10px;background:rgba(0,0,0,.72);color:#fff;font:600 12px var(--mono);padding:2px 7px;border-radius:6px;direction:ltr}
.vth .vp{position:absolute;inset:0;display:grid;place-items:center;opacity:0;transition:opacity .15s}
.vth .vp span{width:54px;height:54px;border-radius:50%;background:var(--red);display:grid;place-items:center;box-shadow:0 8px 24px rgba(0,0,0,.35)}
.vth .vp .ic{width:22px;height:22px;color:#fff}
.vcard:hover .vp,.vcard:focus-visible .vp{opacity:1}
.vcard:hover .vth>.ic{opacity:.25}
.vtx{padding:14px 16px 16px;display:flex;flex-direction:column;gap:6px;flex:1}
.vtx b{font-size:16px;font-weight:800;line-height:1.5}
.vtx p{color:var(--gray);font-size:14px;line-height:1.7;flex:1}
.vtx small{display:flex;gap:10px;color:var(--mut);font-size:13px}
.vtx small i{font-style:normal;font-weight:700}
.vtx small .l1{color:#1b7a3d}.vtx small .l2{color:#a8640a}.vtx small .l3{color:var(--red)}
.lib-empty{grid-column:1/-1;text-align:center;padding:40px 16px;border:1px dashed var(--line);border-radius:16px;color:var(--gray)}
.lib-cta{display:flex;flex-wrap:wrap;align-items:center;gap:16px;margin-top:26px;padding:18px 20px;border-radius:16px;background:var(--soft);border:1px solid var(--line)}
.lib-cta div{flex:1;min-width:220px}
.lib-cta b{font-size:18px}
.lib-cta p{color:var(--gray);margin-top:2px}
</style>
@endverbatim
@endpush

@section('content')
<div id="list">
 <section class="phero band"><div class="wrap">
  <div class="crumbs"><a href="/">الرئيسية</a>/<span>تقنية</span></div>
  <h1>{!! $page?->hero_title !!}</h1>
  <p>{{ $page?->hero_subtitle }}</p>
  <div class="hjump"><a class="btn btn-red" href="#articles">المقالات</a><a class="btn btn-ghost" href="#library">مكتبة الفيديوهات التقنية</a></div>
 </div></section>
 <section class="band soft" id="articles"><div class="wrap tlay">
  <div>
   <div class="chips" id="af" style="margin-bottom:24px"></div>
   <div class="agrid" id="ag">
    @foreach ($articles as $a)
     @include('site.partials.article-card', ['a' => $a, 'eager' => $loop->index < 2])
    @endforeach
   </div>
   <button class="btn btn-ghost" id="am" type="button" style="display:flex;margin:26px auto 0" hidden></button>
  </div>
  <aside class="sticky" id="side1"></aside>
 </div></section>
 <section class="band" id="library"><div class="wrap">
  <div class="lib-h">
   <div><span class="chip">Tech Video Library</span><h2>مكتبة الفيديوهات التقنية</h2><p>شروحات قصيرة ومركزة من فريق Senior، مقسمة حسب الأداة والمستوى. اختار الموضوع وابدأ.</p></div>
   <div class="lib-n" id="libN"></div>
  </div>
  <div class="lib-bar">
   <label class="lib-find"><span class="sr">ابحث في الفيديوهات</span><span id="lsi"></span><input id="lq" type="search" placeholder="ابحث بالأداة أو الموضوع، مثلًا Kubernetes" autocomplete="off"></label>
   <div class="chips" id="lf" role="group" aria-label="فلتر بالموضوع"></div>
  </div>
  <div class="lib" id="lib" aria-live="polite"></div>
  <div class="lib-cta"><div><b>عايز تكمل الموضوع للآخر؟</b><p>الفيديوهات دي مقدمة. في كورسات Senior بتطبق كل ده على بنية حقيقية مع منتور.</p></div><a class="btn btn-red" href="/courses">شوف الكورسات</a></div>
 </div></section>
</div>
@endsection

@push('scripts')
@verbatim
<script>
{
const { ic, esc, infinity, modal } = UI; const D = SD; const $ = s => document.querySelector(s);
/* articles had no address of their own before: /blog#docker-image-size now opens /blog/docker-image-size */
const old = location.hash.slice(1);
if (old && [...document.querySelectorAll('.acard')].some(c => c.pathname === '/blog/' + old)) location.replace('/blog/' + old);
const cards = [...document.querySelectorAll('#ag .acard')];
const count = t => cards.filter(c => !t || c.dataset.tag === t).length;
const tags = [...new Set(cards.map(c => c.dataset.tag))].sort((a, b) => count(b) - count(a));
/* every card is in the page (search engines follow them all); only the first ones show until "more" is pressed */
const STEP = 12; let tag = '', shown = STEP;
$('#af').innerHTML = ['', ...tags].map(t => `<button class="fchip" type="button" data-k="${esc(t)}" aria-pressed="${t === ''}">${esc(t || 'الكل')} <small>(${count(t)})</small></button>`).join('');
const renderCards = () => {
  let n = 0;
  cards.forEach(c => { const on = !tag || c.dataset.tag === tag; c.hidden = !on || ++n > shown; });
  $('#am').style.display = n > shown ? 'flex' : 'none';
  $('#am').textContent = `عرض مقالات أكتر (${n - shown})`;
};
$('#af').onclick = e => {
  const b = e.target.closest('.fchip'); if (!b) return;
  $('#af').querySelectorAll('.fchip').forEach(x => x.setAttribute('aria-pressed', x === b));
  tag = b.dataset.k; shown = STEP; renderCards();
};
$('#am').hidden = false;
$('#am').onclick = () => { const next = shown; shown += STEP; renderCards(); cards.filter(c => !c.hidden)[next]?.focus({ preventScroll: true }); };
renderCards();

/* left panel: Senior courses promo video (same box as /jobs; video link in data.js → promoVideo) */
$('#side1').innerHTML = UI.coursesBox(); UI.wirePlayer($('#side1'));

/* tech video library (videos in data.js → techVideos) */
const V = D.techVideos || [];
const LV = { 'مبتدئ': 'l1', 'متوسط': 'l2', 'متقدم': 'l3' };
const topics = [...new Set(V.map(v => v.topic))];
const mins = V.reduce((s, v) => { const [m, x] = v.dur.split(':').map(Number); return s + m + x / 60; }, 0);
$('#libN').innerHTML = [[V.length, 'فيديو'], [topics.length, 'موضوع'], [Math.round(mins / 60 * 10) / 10, 'ساعة شرح']].map(([n, t]) => `<div><b>${n}</b><span>${t}</span></div>`).join('');
$('#lsi').innerHTML = ic('search');
let topic = '';
$('#lf').innerHTML = [['', 'الكل', V.length], ...topics.map(t => [t, t, V.filter(v => v.topic === t).length])]
  .map(([k, t, n]) => `<button class="fchip" type="button" data-k="${esc(k)}" aria-pressed="${k === ''}">${esc(t)} <small>(${n})</small></button>`).join('');
const vcard = v => `<button class="vcard" type="button" data-v="${V.indexOf(v)}"><span class="vth">${ic(v.icon)}<span class="chip">${esc(v.topic)}</span><span class="vd">${esc(v.dur)}</span><span class="vp"><span>${ic('play')}</span></span></span>
  <span class="vtx"><b>${esc(v.title)}</b><p>${esc(v.desc)}</p><small><i class="${LV[v.level] || ''}">${esc(v.level)}</i><span dir="ltr">${esc(v.dur)}</span></small></span></button>`;
const renderLib = () => {
  const q = $('#lq').value.trim().toLowerCase();
  const L = V.filter(v => (!topic || v.topic === topic) && (!q || [v.title, v.desc, v.topic, v.level].join(' ').toLowerCase().includes(q)));
  $('#lf').querySelectorAll('.fchip').forEach(b => b.setAttribute('aria-pressed', b.dataset.k === topic));
  $('#lib').innerHTML = L.length ? L.map(vcard).join('') : `<div class="lib-empty"><b>مفيش فيديوهات بالبحث ده</b><br>جرّب كلمة تانية أو اختار "الكل".</div>`;
};
$('#lf').onclick = e => { const b = e.target.closest('.fchip'); if (!b) return; topic = b.dataset.k; renderLib(); };
$('#lq').addEventListener('input', renderLib);
$('#lib').onclick = e => {
  const b = e.target.closest('[data-v]'); if (!b) return;
  const v = V[+b.dataset.v];
  const body = UI.videoPlayer(v.url, v.title)
    || `<div class="vmodal"><div>${infinity()}<b>الفيديو هيتعرض هنا</b><p style="color:#aaa;margin-top:6px">${esc(v.topic)} · ${esc(v.level)} · ${esc(v.dur)}</p></div></div>`;
  modal(`<h3 style="font-size:22px;font-weight:800;padding-inline-end:40px">${esc(v.title)}</h3>${body}<p style="margin-top:12px;color:var(--gray)">${esc(v.desc)}</p>`).querySelector('.modal-box').classList.add('wide');
  if (v.url) UI.track('video_play', { label: v.title });
};
renderLib();
}
</script>
@endverbatim
@endpush
