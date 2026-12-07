@extends('site.layout')

@push('head')
@verbatim
<style>
/* VOICE  job board of a training academy: clear, scannable, trustworthy
   IDEA   a careers bulletin: posts with cover, title, date and a link out; Senior course ads beside it
   PICTURE the feed itself, switchable between list, grid and compact rows
   COLOUR site tokens: soft ground, white surfaces, Senior red for actions, one black featured ad
   TYPE   Cairo (site face); Latin job titles read left to right
   LAYOUT role names as plain text in the hero sentence, newsletter beside it; toolbar (search, role filter menu, icon view switch); always opens on the list view, newest first over the feed; course ads in the left column; stacks under 900px */
.jlay{display:grid;grid-template-columns:minmax(0,8fr) minmax(0,4fr);gap:28px;align-items:start}
@media(max-width:960px){.jlay{grid-template-columns:minmax(0,1fr)}}
.bar{background:#fff;border:1px solid var(--line);border-radius:16px;margin-bottom:18px;scroll-margin-top:100px}
.find{position:relative;padding:14px 14px 0}
.find .ic{position:absolute;inset-inline-start:30px;top:calc(50% + 7px);transform:translateY(-50%);width:20px;height:20px;color:var(--mut);pointer-events:none}
.find input{width:100%;height:50px;border-radius:12px;border:1px solid var(--line);background:var(--soft);font:600 16px Cairo,sans-serif;color:var(--ink);padding-inline:46px 14px}
.find input:focus{outline:2px solid var(--red);outline-offset:1px;background:#fff}
.tool{display:flex;flex-wrap:wrap;gap:10px;align-items:center;padding:10px 14px}
.tool p{color:var(--mut);font-size:15px;margin-inline-end:auto}
.tool p b{color:var(--ink)}
.tool select{min-width:200px;height:40px;border-radius:10px;border:1px solid var(--line);background:#fff;padding:0 10px;font:600 14px Cairo,sans-serif;color:var(--ink)}
.views{display:flex;gap:4px}
.views button{display:grid;place-items:center;width:40px;height:40px;padding:0;border:1px solid var(--line);border-radius:10px;background:#fff;color:var(--mut);cursor:pointer;transition:color .15s,border-color .15s}
.views button:hover{color:var(--ink);border-color:var(--gray)}
.views button[aria-pressed=true]{color:var(--red);border-color:var(--red);background:#fff6f5}
.views button:focus-visible{outline:2px solid var(--red);outline-offset:2px}
.views svg{width:20px;height:20px;fill:none;stroke:currentColor;stroke-width:1.8}
.phero .jlead{max-width:72ch;line-height:1.9}
.rl{direction:ltr;unicode-bidi:isolate;white-space:nowrap}
.feed{display:grid;gap:16px}
.feed.grid{grid-template-columns:repeat(2,minmax(0,1fr))}
@media(max-width:640px){.feed.grid{grid-template-columns:minmax(0,1fr)}}
.post{display:grid;grid-template-columns:230px minmax(0,1fr);border:1px solid var(--line);border-radius:16px;background:#fff;overflow:hidden;transition:border-color .15s,transform .15s}
.post:hover{border-color:var(--red);transform:translateY(-2px)}
.grid .post,.more .post{grid-template-columns:minmax(0,1fr)}
@media(max-width:640px){.post{grid-template-columns:minmax(0,1fr)}}
.cover{position:relative;display:grid;place-items:center;min-height:180px;height:100%;color:#fff;overflow:hidden;background:repeating-linear-gradient(135deg,rgba(255,255,255,.035) 0 10px,transparent 10px 20px),linear-gradient(150deg,#26262c,#0e0e10 58%,#5a0000)}
.grid .cover,.more .cover{min-height:150px}
.cover img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
.cover .ic{width:54px;height:54px;stroke-width:1.3;opacity:.9}
.cover .rn{position:absolute;bottom:12px;inset-inline:14px;direction:ltr;text-align:right;font:800 15px Cairo,sans-serif;text-shadow:0 1px 8px rgba(0,0,0,.6)}
.cover .dt{position:absolute;top:12px;inset-inline-start:12px;background:rgba(0,0,0,.55);border-radius:8px;padding:4px 10px;font-size:13px;font-weight:700;white-space:nowrap}
.cover .new{position:absolute;top:12px;inset-inline-end:12px;background:var(--red);border-radius:8px;padding:3px 10px;font-size:13px;font-weight:800}
.ptx{padding:18px 20px;display:flex;flex-direction:column;gap:8px}
.ptx h3{font-size:19px;font-weight:800;line-height:1.35;direction:ltr;text-align:right}
.ptx h3 a:hover{color:var(--red)}
.co{color:var(--gray);font-size:14px;display:flex;flex-wrap:wrap;gap:4px 14px}
.co span{display:inline-flex;align-items:center;gap:5px}
.co .ic{width:16px;height:16px;color:var(--mut)}
.ptx p{color:var(--gray);font-size:15px;line-height:1.75}
.tags{display:flex;flex-wrap:wrap;gap:6px}
.tags span{direction:ltr;font:600 12px var(--mono);background:var(--soft);padding:3px 9px;border-radius:6px;color:var(--ink)}
.pfoot{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:auto;padding-top:6px}
.pfoot .chip{font-size:12px}
.pfoot .acts{margin-inline-start:auto;display:flex;gap:8px;flex-wrap:wrap}
.grid .pfoot .acts{margin-inline-start:0;width:100%}
.grid .pfoot .acts .btn{flex:1 1 130px;justify-content:center;white-space:nowrap;padding:0 12px}
.btn-line{border-color:var(--line);background:#fff;color:var(--ink)}
.btn-line:hover{border-color:var(--ink)}
.btn .ic{width:18px;height:18px}
.rows{background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden}
.row{display:grid;grid-template-columns:44px minmax(0,1fr) minmax(0,.7fr) 104px auto;gap:14px;align-items:center;padding:12px 16px}
.row+.row{border-top:1px solid var(--line)}
.row:hover{background:var(--soft)}
.row .ri{width:44px;height:44px;border-radius:10px;background:var(--black);color:#fff;display:grid;place-items:center}
.row .ri .ic{width:22px;height:22px}
.row b{display:block;direction:ltr;text-align:right;font-size:16px}
.row b a:hover{color:var(--red)}
.row small{color:var(--mut);font-size:13px}
.row .wh{font-size:14px;color:var(--gray)}
.row time{font-size:13px;color:var(--mut);white-space:nowrap}
.row .new{color:var(--red);font-weight:800;font-size:12px}
@media(max-width:700px){.row{grid-template-columns:44px minmax(0,1fr) auto}.row .wh,.row time{display:none}}
.empty{text-align:center;padding:44px 20px;color:var(--mut);border:1px dashed var(--line);border-radius:16px;background:#fff}
.empty b{display:block;color:var(--ink);font-size:18px;margin-bottom:6px}
.empty button{margin-top:14px}
.nls{display:flex;flex-wrap:wrap;gap:12px 16px;align-items:center;margin-top:22px;padding:16px 18px;border:1px solid var(--line);border-radius:14px;background:#fff}
.nls .nt{display:flex;gap:12px;align-items:center;flex:1 1 300px}
.nls .nt>.ic{width:40px;height:40px;padding:9px;border-radius:10px;background:#fbeeee;color:var(--red);flex:none}
.nls .nt b{display:block;font-size:16px}
.nls .nt small{display:block;color:var(--mut);font-size:13px}
.nls .nf{display:flex;flex-wrap:wrap;gap:8px;flex:2 1 400px}
.nls input,.nls select{height:44px;border-radius:10px;border:1px solid var(--line);background:#fff;font:500 15px Cairo,sans-serif;color:var(--ink);padding:0 12px}
.nls input{flex:1 1 180px}
.nls select{flex:0 1 170px;direction:ltr}
.nls .btn{min-height:44px}
.cbox{border:1px solid var(--line);border-radius:18px;background:#fff;padding:14px;display:grid;gap:12px}
.cbox .cb-h{display:flex;align-items:center;gap:10px;padding:2px 4px 0}
.cbox .cb-h img{width:30px;height:30px;flex:none}
.cbox .cb-h b{display:block;font-size:17px;font-weight:900;line-height:1.3}
.cbox .cb-h small{display:block;color:var(--gray);font-size:13px}
.cbox .btn{justify-content:center}
.fitl{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-top:14px;border:1.5px solid var(--red);border-radius:14px;padding:14px 16px;background:#fff}
.fitl small{display:block;color:var(--red);font-weight:800;font-size:13px}
.fitl b{font-size:16px}
.jd-meta{display:flex;flex-wrap:wrap;gap:8px 18px;margin-top:16px;color:#c9c5c5}
.jd-meta span{display:inline-flex;align-items:center;gap:6px}
.jd-meta .ic{width:18px;height:18px}
html[data-mode=light] .jd-meta{color:var(--gray)}
.jd h1{direction:ltr;text-align:right}
.art{background:#fff;border:1px solid var(--line);border-radius:16px;overflow:hidden}
.art .cover{min-height:clamp(200px,28vw,300px)}
.art .cover .ic{width:90px;height:90px}
.art .cover .rn{font-size:20px;bottom:18px;inset-inline:22px}
.art-in{padding:clamp(20px,3.4vw,36px)}
.art-in h2{font-size:21px;font-weight:800;margin:26px 0 10px}
.art-in h2:first-child{margin-top:0}
.art-in p{font-size:17px;line-height:1.9;margin-bottom:12px;color:var(--gray)}
.art-in ul{display:grid;gap:8px;padding:0;list-style:none}
.art-in li{display:flex;gap:10px;font-size:16px;line-height:1.7}
.art-in li .ic{width:20px;height:20px;color:var(--red);flex:none;margin-top:4px}
.jfacts{display:grid;grid-template-columns:repeat(auto-fit,minmax(120px,1fr));gap:1px;background:var(--line);border-block:1px solid var(--line)}
.jfacts div{background:#fff;padding:12px 16px}
.jfacts dt{color:var(--mut);font-size:13px}
.jfacts dd{font-weight:800;margin:0;font-size:15px}
.apply{display:flex;flex-wrap:wrap;gap:14px;align-items:center;margin-top:28px;padding:20px;border-radius:14px;background:var(--soft)}
.apply div{flex:1 1 220px}
.apply b{font-size:17px}
.apply p{font-size:14px;margin:2px 0 0}
.fit{border:1.5px solid var(--red);border-radius:16px;background:#fff;padding:18px;display:grid;gap:8px}
.fit small{color:var(--red);font-weight:800;font-size:13px}
.fit b{font-size:17px}
.fit p{color:var(--gray);font-size:14px}
.back{display:inline-flex;align-items:center;gap:6px;font-weight:700;margin-bottom:16px;color:var(--red)}
.back .ic{width:18px;height:18px;transform:scaleX(-1)}
.more{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,300px),1fr));gap:16px}
.jhero{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:clamp(24px,4vw,56px);align-items:center}
@media(max-width:960px){.jhero{grid-template-columns:minmax(0,1fr)}}
.hnl{display:grid;gap:14px;border:1px solid var(--dl);border-radius:18px;padding:20px;background:linear-gradient(160deg,rgba(165,0,0,.2),rgba(255,255,255,.02) 70%)}
.hnl .nl-tx{display:flex;gap:12px;align-items:center}
.hnl .nl-tx .ic{width:40px;height:40px;flex:none;padding:9px;border-radius:12px;background:rgba(227,38,45,.16);color:#ff8a8a}
.hnl .nl-tx b{display:block;color:#fff;font-size:18px;font-weight:800}
.hnl .nl-tx small{display:block;font-size:14px;color:#a9a5a5}
.hnl .nl-row{display:flex;gap:8px}
.hnl .nl-row input{flex:1;min-width:0;height:46px;border-radius:12px;border:1px solid var(--dl);background:rgba(255,255,255,.06);color:#fff;padding:0 14px;font:500 16px Cairo,sans-serif}
.hnl .nl-row input::placeholder{color:#7d7979}
.hnl .nl-row .btn{height:46px;flex:none;padding-inline:22px}
.hnl .nl-pick{display:flex;flex-wrap:wrap;align-items:center;gap:8px}
.hnl .nl-q{flex:1 1 100%;font-size:14px;font-weight:700;color:#fff}
.hnl .nl-q em{font-style:normal;font-weight:600;font-size:12px;color:var(--red2)}
.hnl .nl-op{display:inline-flex;align-items:center;gap:8px;min-height:38px;padding:4px 12px;border:1px solid var(--dl);border-radius:99px;cursor:pointer;font-size:14px;font-weight:600;color:#c4c0c0;transition:border-color .15s,background .15s,color .15s}
.hnl .nl-op .ic{width:16px;height:16px}
.hnl .nl-op:hover{border-color:rgba(227,38,45,.6)}
.hnl .nl-op input{width:16px;height:16px;margin:0;flex:none;accent-color:var(--red2);cursor:pointer}
.hnl .nl-op:has(input:checked){border-color:var(--red2);background:rgba(227,38,45,.14);color:#fff}
.hnl .nl-op:has(input:focus-visible){outline:3px solid var(--red2);outline-offset:2px}
html[data-mode=light] .hnl{border-color:var(--line);background:linear-gradient(160deg,#fbeeee,#fff 70%);box-shadow:0 18px 40px -28px rgba(80,0,0,.35)}
html[data-mode=light] .hnl .nl-tx .ic{background:#fbeeee;color:var(--red)}
html[data-mode=light] .hnl .nl-tx b,html[data-mode=light] .hnl .nl-q{color:var(--ink)}
html[data-mode=light] .hnl .nl-tx small{color:var(--gray)}
html[data-mode=light] .hnl .nl-row input{background:#fff;border-color:var(--line);color:var(--ink)}
html[data-mode=light] .hnl .nl-op{border-color:var(--line);background:#fff;color:var(--gray)}
html[data-mode=light] .hnl .nl-op:has(input:checked){border-color:var(--red);background:#fbeeee;color:var(--red)}
@media(max-width:480px){.hnl .nl-row{flex-wrap:wrap}.hnl .nl-row .btn{flex:1 1 100%;justify-content:center}}
</style>
@endverbatim
@endpush

@section('content')
<div id="list">
 <section class="phero band"><div class="wrap jhero"><div>
  <div class="crumbs"><a href="/">الرئيسية</a>/<span>وظائف في المجال</span></div>
  <h1>{!! $page?->hero_title !!}</h1>
  <p class="jlead">{!! str_replace(':roles', '<span id="roles"></span>', e($page?->hero_subtitle)) !!}</p></div>
  <form class="hnl" id="hnl" novalidate><div class="nl-tx"><span id="hnlic"></span><span><b>{{ setting('footer.newsletter_title') }}</b><small>{{ setting('footer.newsletter_subtitle') }}</small></span></div>
   <div class="nl-row"><label class="sr" for="hnl-mail">الإيميل</label><input id="hnl-mail" name="email" type="email" dir="ltr" required placeholder="you@example.com" autocomplete="email"><button class="btn btn-red" type="submit">اشترك</button></div>
   <div class="nl-pick" role="group" aria-labelledby="hnl-q"><span class="nl-q" id="hnl-q">{{ setting('footer.newsletter_question') }} <em>(اختار واحدة على الأقل)</em></span></div></form>
 </div></section>
 <section class="band soft"><div class="wrap jlay">
  <div>
   <div class="bar">
    <label class="find"><span class="sr">ابحث في الوظائف</span><span id="si"></span><input id="q" type="search" placeholder="ابحث بالوظيفة أو الشركة أو الأداة، مثلًا AWS" autocomplete="off"></label>
    <div class="tool"><p id="count" aria-live="polite"></p>
     <label><span class="sr">فلتر بالمجال</span><select id="role"><option value="">كل الوظائف</option></select></label>
     <div class="views" id="views" role="group" aria-label="طريقة العرض">
      <button type="button" data-v="list" title="عرض قائمة" aria-label="عرض قائمة"><svg viewBox="0 0 24 24"><rect x="3" y="4" width="7" height="6" rx="1.5"/><rect x="3" y="14" width="7" height="6" rx="1.5"/><path d="M13 6h8M13 9h5M13 16h8M13 19h5"/></svg></button>
      <button type="button" data-v="grid" title="عرض شبكة" aria-label="عرض شبكة"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="3" width="7.5" height="7.5" rx="1.5"/><rect x="3" y="13.5" width="7.5" height="7.5" rx="1.5"/><rect x="13.5" y="13.5" width="7.5" height="7.5" rx="1.5"/></svg></button>
      <button type="button" data-v="rows" title="عرض مختصر" aria-label="عرض مختصر"><svg viewBox="0 0 24 24"><path d="M3 5h18M3 10h18M3 15h18M3 20h18"/></svg></button>
     </div></div>
   </div>
   <div id="feed"></div>
   <p class="note">الوظائف المعروضة نماذج توضيحية لشكل الصفحة، وروابط التقديم بتفتح بحث LinkedIn عن نفس الوظيفة.</p>
  </div>
  <aside class="sticky" id="side1"></aside>
 </div></section>
</div>
<div id="one" hidden></div>
@endsection

@push('scripts')
@verbatim
<script>
{
const { ic, esc, fmtDate, sendForm, toast } = UI; const D = SD; const $ = s => document.querySelector(s);
const R = D.jobRoles, J = D.jobs;
const roleIc = r => (R.find(x => x.name === r) || {}).icon || 'briefcase';
const now = new Date(), today = Date.UTC(now.getFullYear(), now.getMonth(), now.getDate());
const age = d => Math.round((today - Date.parse(d + 'T00:00:00Z')) / 864e5);
const ago = d => { const n = Math.max(0, age(d)); return n === 0 ? 'النهارده' : n === 1 ? 'امبارح' : n === 2 ? 'من يومين' : n <= 10 ? `من ${n} أيام` : `من ${n} يوم`; };
const day = d => fmtDate(d, { day: 'numeric', month: 'long', year: 'numeric' });
const isNew = j => age(j.date) <= 2;
const host = u => { try { return new URL(u).hostname.replace(/^www\./, ''); } catch (e) { return ''; } };
const nJobs = n => n === 1 ? 'وظيفة واحدة' : n === 2 ? 'وظيفتين' : n >= 3 && n <= 10 ? `${n} وظايف` : `${n} وظيفة`;
const extBtn = (j, cls = '') => `<a class="btn btn-red ${cls}" href="${esc(j.url)}" target="_blank" rel="noopener noreferrer">قدّم على الوظيفة${ic('link')}</a>`;
const cover = (j, big) => `<span class="cover">${j.img ? `<img src="${esc(j.img)}" alt="" loading="lazy">` : ic(roleIc(j.role))}
  <span class="dt">${big ? day(j.date) : ago(j.date)}</span>${isNew(j) ? '<span class="new">جديدة</span>' : ''}<span class="rn">${esc(j.role)}</span></span>`;
const card = j => `<article class="post"><a href="#${esc(j.id)}" tabindex="-1" aria-hidden="true">${cover(j)}</a>
  <div class="ptx"><h3><a href="#${esc(j.id)}">${esc(j.title)}</a></h3>
   <div class="co"><span>${ic('building')}${esc(j.co)}</span><span>${ic('pin')}${esc(j.city)}</span><span>${ic('calendar')}<time datetime="${esc(j.date)}">${day(j.date)}</time></span></div>
   <p>${esc(j.excerpt)}</p><div class="tags">${j.tags.map(t => `<span>${esc(t)}</span>`).join('')}</div>
   <div class="pfoot"><span class="chip">${esc(j.mode)}</span><span class="chip">${esc(j.level)}</span>
    <span class="acts"><a class="btn btn-line sm" href="#${esc(j.id)}">التفاصيل</a>${extBtn(j, 'sm')}</span></div></div></article>`;
const row = j => `<div class="row"><span class="ri">${ic(roleIc(j.role))}</span>
  <div><b><a href="#${esc(j.id)}">${esc(j.title)}</a></b><small>${esc(j.co)} · ${esc(j.mode)} · ${esc(j.level)}${isNew(j) ? ' · <span class="new">جديدة</span>' : ''}</small></div>
  <span class="wh">${esc(j.city)}</span><time datetime="${esc(j.date)}">${day(j.date)}</time>
  <a class="btn btn-red sm" href="${esc(j.url)}" target="_blank" rel="noopener noreferrer" aria-label="قدّم على ${esc(j.title)}">قدّم${ic('link')}</a></div>`;

/* newsletter: one light strip under the feed */
let nlN = 0;
const nlStrip = role => { const n = ++nlN; return `<form class="nls" novalidate>
  <div class="nt">${ic('mail')}<div><b>الوظايف الجديدة توصلك على إيميلك</b><small>رسالة أول ما ننزل وظيفة جديدة، وتقدر تلغي في أي وقت.</small></div></div>
  <div class="nf"><label class="sr" for="nl${n}m">الإيميل</label><input id="nl${n}m" name="email" type="email" dir="ltr" required placeholder="you@example.com" autocomplete="email">
   <label class="sr" for="nl${n}r">المجال</label><select id="nl${n}r" name="role"><option value="">كل المجالات</option>${R.map(r => `<option${r.name === role ? ' selected' : ''}>${esc(r.name)}</option>`).join('')}</select>
   <button class="btn btn-red" type="submit">اشترك</button></div></form>`; };
const wireNl = root => root.querySelectorAll('.nls').forEach(f => {
  f.noValidate = false;
  sendForm(f, 'newsletter', d => { f.reset(); toast('تم الاشتراك — هتوصلك ' + (d.role ? 'وظايف ' + d.role : 'كل الوظايف الجديدة')); }, { source: 'jobs-feed', 'topics[]': 'jobs' });
});

/* left panel: one box with a courses video and a link to the courses page */
const course = id => (D.courses || []).find(c => c.id === id) || {};
const vbox = () => `<div class="cbox"><div class="cb-h"><img src="${esc(SITE.mark)}" alt=""><div><b>اتعلم المطلوب في الوظايف دي</b><small>كورسات Senior أونلاين وحضوري</small></div></div>
  ${UI.coursePlayer()}<a class="btn btn-red" href="/courses">شوف كل الكورسات</a></div>`;
const wireVid = UI.wirePlayer;

/* list view */
let view = 'list';
$('#role').insertAdjacentHTML('beforeend', R.map(r => `<option value="${esc(r.name)}">${esc(r.name)} (${J.filter(j => j.role === r.name).length})</option>`).join(''));
$('#si').innerHTML = ic('search');
$('#roles').innerHTML = R.map((r, i) => (i ? (i === R.length - 1 ? ' و&nbsp;' : '، ') : '') + `<span class="rl">${esc(r.name)}</span>`).join('');
const render = () => {
  const q = $('#q').value.trim().toLowerCase();
  const role = $('#role').value;
  const L = J.filter(j => (!role || j.role === role) && (!q || [j.title, j.role, j.co, j.city, j.excerpt, j.mode, j.level, ...j.tags].join(' ').toLowerCase().includes(q)))
    .sort((a, b) => b.date.localeCompare(a.date));
  $('#count').innerHTML = `<b>${nJobs(L.length)}</b>${role ? ` في <span dir="ltr">${esc(role)}</span>` : ''}`;
  $('#views').querySelectorAll('button').forEach(b => b.setAttribute('aria-pressed', b.dataset.v === view));
  const f = $('#feed');
  if (!L.length) { f.className = ''; f.innerHTML = `<div class="empty"><b>مفيش وظايف بالبحث ده دلوقتي</b>جرّب كلمة تانية أو مجال تاني، أو اشترك في النشرة فوق ونبعتلك أول ما ينزل جديد.<br><button class="btn btn-line sm" type="button" id="clr">امسح البحث</button></div>`; return; }
  if (view === 'rows') { f.className = 'rows'; f.innerHTML = L.map(row).join(''); }
  else { f.className = 'feed' + (view === 'grid' ? ' grid' : ''); f.innerHTML = L.map(card).join(''); }
};
$('#views').onclick = e => { const b = e.target.closest('[data-v]'); if (!b) return; view = b.dataset.v; render(); };
$('#q').addEventListener('input', render); $('#role').addEventListener('change', render);
$('#feed').addEventListener('click', e => { if (e.target.id === 'clr') { $('#q').value = ''; $('#role').value = ''; render(); $('#q').focus(); } });
/* hero newsletter: same three topics as the footer one, all ticked by default */
(() => {
  const f = $('#hnl'); $('#hnlic').outerHTML = ic('mail');
  const TOPIC_RANK = t => { const i = ['jobs', 'courses', 'news'].indexOf(t.value); return i < 0 ? 99 : i; };
  f.querySelector('.nl-pick').insertAdjacentHTML('beforeend', /* topics from the admin newsletter settings, in this page's order: jobs, courses, news, then any others */
    SITE.footer.nlTopics.slice().sort((a, b) => TOPIC_RANK(a) - TOPIC_RANK(b))
    .map(t => `<label class="nl-op"><input type="checkbox" name="topics[]" value="${esc(t.value)}" checked>${ic(t.icon)}${esc(t.label)}</label>`).join(''));
  const boxes = [...f.querySelectorAll('input[name="topics[]"]')];
  const need = () => boxes[0].setCustomValidity(boxes.some(b => b.checked) ? '' : 'اختار نوع واحد على الأقل من النشرة');
  boxes.forEach(b => b.addEventListener('change', need)); need();
  f.noValidate = false;
  sendForm(f, 'newsletter', () => { const picked = boxes.filter(b => b.checked).map(b => b.parentNode.textContent.trim()); f.reset(); need(); toast('تم الاشتراك — هيوصلك على إيميلك: ' + picked.join(' · ')); }, { source: 'jobs' });
})();
$('#side1').innerHTML = vbox(); wireVid($('#side1'));
render();

/* detail view: /jobs#<id> */
const FIT = { 'DevOps Engineer': 'devops-diploma', 'Cloud Engineer': 'aws-pro', 'SRE Engineer': 'kubernetes', 'Infrastructure Engineer': 'rhcsa', 'System Administrator': 'rhcsa', 'System Engineer': 'rhcsa', 'Security Engineer': 'devsecops', 'Application Support': 'linux', 'IT Support': 'linux' };
const listTitle = document.title;
function route() {
  const j = J.find(x => x.id === decodeURIComponent(location.hash.slice(1)));
  $('#list').hidden = !!j; $('#one').hidden = !j;
  if (!j) { document.title = listTitle; return; }
  const more = J.filter(x => x !== j).sort((a, b) => (b.role === j.role) - (a.role === j.role) || b.date.localeCompare(a.date)).slice(0, 3);
  const fc = course(FIT[j.role]);
  const fit = fc.id ? `<a class="fitl" href="/courses#${esc(fc.id)}"><span><small>اتأهل للوظيفة دي مع Senior</small><b>${esc(fc.title)}</b></span><span class="btn btn-line sm">شوف الكورس</span></a>` : '';
  const facts = [['المجال', j.role], ['نظام العمل', j.mode], ['المستوى', j.level], ['النوع', j.type]];
  $('#one').innerHTML = `<section class="phero band jd"><div class="wrap">
   <div class="crumbs"><a href="/">الرئيسية</a>/<a href="#jobs">وظائف في المجال</a>/<span dir="ltr">${esc(j.role)}</span></div>
   <h1>${esc(j.title)}</h1>
   <div class="jd-meta"><span>${ic('building')}${esc(j.co)}</span><span>${ic('pin')}${esc(j.city)}</span><span>${ic('calendar')}اتنشرت ${day(j.date)} (${ago(j.date)})</span></div></div></section>
  <section class="band soft"><div class="wrap jlay">
   <div><a class="back" href="#jobs">${ic('arrow')}كل الوظائف</a>
    <article class="art">${cover(j, 1)}<dl class="jfacts">${facts.map(([k, v]) => `<div><dt>${k}</dt><dd dir="auto">${esc(v)}</dd></div>`).join('')}</dl><div class="art-in">
     <h2>عن الوظيفة</h2>${j.body.map(p => `<p>${esc(p)}</p>`).join('')}
     <h2>المطلوب</h2><ul>${j.reqs.map(r => `<li>${ic('check')}<span>${esc(r)}</span></li>`).join('')}</ul>
     <h2>الأدوات</h2><div class="tags">${j.tags.map(t => `<span>${esc(t)}</span>`).join('')}</div>
     <div class="apply"><div><b>التقديم من بره الموقع</b><p>الرابط هيفتحلك صفحة الوظيفة على <span dir="ltr">${esc(host(j.url))}</span> وتكمل التقديم هناك.</p></div>${extBtn(j)}</div>${fit}
    </div></article>
    ${nlStrip(j.role)}</div>
   <aside class="sticky">${vbox()}</aside></div></section>
  <section class="band"><div class="wrap"><div class="sec-head"><h2>وظايف تانية ممكن تهمك</h2></div><div class="more">${more.map(card).join('')}</div></div></section>`;
  wireNl($('#one')); wireVid($('#one'));
  document.title = j.title + ' — وظائف في المجال'; scrollTo(0, 0);
}
addEventListener('hashchange', () => { route(); if (location.hash === '#jobs' || !location.hash) scrollTo(0, 0); });
route();
}
</script>
@endverbatim
@endpush
