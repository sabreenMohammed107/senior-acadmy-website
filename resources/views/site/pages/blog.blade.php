@extends('site.layout')

@push('head')
@verbatim
<style>
/* LAYOUT articles in the main column, Senior courses video in the left column (same box as the jobs page);
   the tech video library runs full width under them; stacks under 960px */
.tlay{display:grid;grid-template-columns:minmax(0,8fr) minmax(0,4fr);gap:28px;align-items:start}
@media(max-width:960px){.tlay{grid-template-columns:minmax(0,1fr)}}
.feat{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:20px;margin-bottom:20px}
.acard{display:flex;flex-direction:column;border:1px solid var(--line);border-radius:16px;overflow:hidden;background:#fff;transition:border-color .15s,transform .15s}
.acard:hover{border-color:var(--red);transform:translateY(-3px)}
.acard[hidden]{display:none}
.acard .art{aspect-ratio:16/8;position:relative;background:repeating-linear-gradient(135deg,rgba(255,255,255,.035) 0 10px,transparent 10px 20px),linear-gradient(150deg,#26262c,#0e0e10 60%,#5a0000);display:grid;place-items:center;color:rgba(255,255,255,.85)}
.acard .art .ic{width:64px;height:64px;stroke-width:1.3}
.acard .art .chip{position:absolute;top:14px;inset-inline-start:14px}
.acard .tx{padding:18px 20px;display:flex;flex-direction:column;gap:8px;flex:1}
.acard h3{font-size:19px;font-weight:800;line-height:1.45}
.acard p{color:var(--gray);font-size:15px;flex:1}
.acard small{color:var(--mut)}
.feat .acard:first-child .art{aspect-ratio:16/9}
.feat .acard:first-child h3{font-size:24px}
.agrid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px}
.more3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:20px}
@media(max-width:1100px){.feat{grid-template-columns:minmax(0,1fr)}}
@media(max-width:900px){.more3{grid-template-columns:repeat(2,minmax(0,1fr))}}
@media(max-width:600px){.agrid,.more3{grid-template-columns:minmax(0,1fr)}}
.post{max-width:760px}
.post p{font-size:18px;line-height:1.9;margin-bottom:20px}
.post pre{direction:ltr;text-align:left;background:var(--black);color:#e6e6e6;padding:20px;border-radius:12px;font:14px/1.7 var(--mono);margin:6px 0 26px;overflow-x:auto}
.post .meta{color:#b9b5b5}
.hjump{display:flex;flex-wrap:wrap;gap:10px;margin-top:22px}

/* left panel: courses video box (shared look with /jobs) */
.cbox{border:1px solid var(--line);border-radius:18px;background:#fff;padding:14px;display:grid;gap:12px}
.cbox .cb-h{display:flex;align-items:center;gap:10px;padding:2px 4px 0}
.cbox .cb-h img{width:30px;height:30px;flex:none}
.cbox .cb-h b{display:block;font-size:17px;font-weight:900;line-height:1.3}
.cbox .cb-h small{display:block;color:var(--gray);font-size:13px}
.cbox .btn{justify-content:center}
.cbox .cb-lib{display:flex;align-items:center;justify-content:center;gap:6px;color:var(--red);font-weight:800;font-size:14px}
.cbox .cb-lib .ic{width:18px;height:18px}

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
.vframe{position:relative;aspect-ratio:16/9;border-radius:12px;overflow:hidden;background:#000;margin-top:10px}
.vframe iframe,.vframe video{position:absolute;inset:0;width:100%;height:100%;border:0}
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
   <div class="feat" id="feat"></div>
   <div class="agrid" id="ag"></div>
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
<div id="one" hidden></div>
@endsection

@push('scripts')
@verbatim
<script>
{
const { ic, esc, fmtDate, infinity, modal } = UI; const D = SD; const $ = s => document.querySelector(s);
const card = a => `<a class="acard" href="#${a.slug}" data-tag="${esc(a.tag)}"><span class="art">${ic(a.icon)}<span class="chip">${esc(a.tag)}</span></span>
 <span class="tx"><h3>${esc(a.title)}</h3><p>${esc(a.excerpt)}</p><small>${fmtDate(a.date, { day: 'numeric', month: 'long', year: 'numeric' })} · ${a.mins} دقايق قراءة</small></span></a>`;
const A = D.articles;
$('#feat').innerHTML = card(A[0]) + `<div style="display:grid;gap:20px">${card(A[1])}</div>`;
$('#ag').innerHTML = A.slice(2).map(card).join('');
const tags = ['الكل', ...new Set(A.map(a => a.tag))];
$('#af').innerHTML = tags.map((t, i) => `<button class="fchip" aria-pressed="${i === 0}">${esc(t)}</button>`).join('');
$('#af').onclick = e => {
  const b = e.target.closest('.fchip'); if (!b) return;
  $('#af').querySelectorAll('.fchip').forEach(x => x.setAttribute('aria-pressed', x === b));
  document.querySelectorAll('#list .acard').forEach(c => c.hidden = !(b.textContent === 'الكل' || c.dataset.tag === b.textContent));
};

/* left panel: Senior courses promo video (same box as /jobs; video link in data.js → promoVideo) */
const ytId = UI.ytId;
const vbox = () => `<div class="cbox"><div class="cb-h"><img src="${esc(SITE.mark)}" alt=""><div><b>اتعلم ده عملي مع Senior</b><small>كورسات DevOps و Cloud أونلاين وحضوري</small></div></div>
  ${UI.coursePlayer()}<a class="btn btn-red" href="/courses">شوف كل الكورسات</a><a class="cb-lib" href="/blog#library">${ic('play')}مكتبة الفيديوهات التقنية</a></div>`;
const wireVid = UI.wirePlayer;
$('#side1').innerHTML = vbox(); wireVid($('#side1'));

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
  const v = V[+b.dataset.v], u = (v.url || '').trim(), yt = u && ytId(u);
  const body = yt ? `<div class="vframe"><iframe src="https://www.youtube-nocookie.com/embed/${esc(yt)}?rel=0&autoplay=1" title="${esc(v.title)}" allow="autoplay; encrypted-media; picture-in-picture; fullscreen"></iframe></div>`
    : u ? `<div class="vframe"><video src="${esc(u)}" controls autoplay playsinline></video></div>`
    : `<div class="vmodal"><div>${infinity()}<b>الفيديو هيتعرض هنا</b><p style="color:#aaa;margin-top:6px">${esc(v.topic)} · ${esc(v.level)} · ${esc(v.dur)}</p></div></div>`;
  modal(`<h3 style="font-size:22px;font-weight:800;padding-inline-end:40px">${esc(v.title)}</h3>${body}<p style="margin-top:12px;color:var(--gray)">${esc(v.desc)}</p>`).querySelector('.modal-box').classList.add('wide');
};
renderLib();

function route() {
  const a = A.find(x => x.slug === location.hash.slice(1));
  $('#list').hidden = !!a; $('#one').hidden = !a;
  if (!a) { document.title = 'تقنية — Senior Academy'; return; }
  const more = A.filter(x => x !== a).slice(0, 3);
  $('#one').innerHTML = `<section class="phero band"><div class="wrap post">
   <div class="crumbs"><a href="/">الرئيسية</a>/<a href="/blog">تقنية</a>/<span>${esc(a.tag)}</span></div>
   <h1 style="max-width:none">${esc(a.title)}</h1><div class="meta" style="margin-top:14px"><span>${ic('calendar')}${fmtDate(a.date, { day: 'numeric', month: 'long', year: 'numeric' })}</span><span>${ic('clock')}${a.mins} دقايق</span><span>${ic('users')}فريق Senior</span></div></div></section>
   <section class="band"><div class="wrap tlay"><article class="post"><p style="font-size:20px;font-weight:700">${esc(a.excerpt)}</p>${a.body.map((p, i) => `<p>${esc(p)}</p>${i === 0 && a.code ? `<pre><code>${esc(a.code)}</code></pre>` : ''}`).join('')}
   <div class="panel" style="background:var(--soft);display:flex;gap:16px;align-items:center;flex-wrap:wrap;margin-top:30px"><div style="flex:1;min-width:220px"><b style="font-size:18px">عايز تتعلم ده عملي؟</b><p style="font-size:16px;margin:4px 0 0">في مسارات Senior بتطبق ده على بنية حقيقية.</p></div><a class="btn btn-red" href="/courses">شوف المسارات</a></div>
   </article><aside class="sticky">${vbox()}</aside></div></section>
   <section class="band soft"><div class="wrap"><div class="sec-head"><h2>مقالات تانية</h2></div><div class="more3">${more.map(card).join('')}</div></div></section>`;
  wireVid($('#one'));
  document.title = a.title; scrollTo(0, 0);
}
addEventListener('hashchange', route); route();
}
</script>
@endverbatim
@endpush
