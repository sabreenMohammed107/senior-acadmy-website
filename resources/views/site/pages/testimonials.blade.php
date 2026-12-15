@extends('site.layout')

@push('head')
@verbatim
<style>
/* hero numbers */
.pstats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:14px;margin-top:30px;max-width:860px}
.pstats div{border:1px solid rgba(255,255,255,.14);border-radius:14px;padding:16px 18px}
.pstats b{display:block;font-size:clamp(30px,4vw,44px);font-weight:900;line-height:1.1;color:#fff}
.pstats span{color:#c9c5c5;font-size:14px;font-weight:600}
.prate{display:inline-flex;align-items:center;gap:10px;margin-top:18px;font-weight:700;color:#e8e4e4}
.prate .stars{font-size:18px}
html[data-mode=light] .pstats div{border-color:var(--line);background:#fff}
html[data-mode=light] .pstats b{color:var(--ink)}
html[data-mode=light] .pstats span,html[data-mode=light] .prate{color:var(--gray)}
/* the jump links stop below the fixed header */
.band[id]{scroll-margin-top:48px}
.jump{display:flex;flex-wrap:wrap;gap:10px;margin-top:24px}

/* how we verify */
.trust{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:14px}
.trust>div{display:flex;gap:14px;align-items:flex-start;padding:18px;border-radius:14px;background:#fff;border:1px solid var(--line)}
.trust .ic{width:40px;height:40px;padding:9px;border-radius:10px;background:#fbefee;color:var(--red);flex:none}
.trust b{display:block;font-size:17px}.trust p{color:var(--mut);font-size:14px;margin-top:4px}

/* toolbar: filters + search */
.tools{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-bottom:22px}
.tools .search{position:relative;flex:1 1 240px;max-width:360px}
.tools .search .ic{position:absolute;inset-inline-start:12px;top:50%;transform:translateY(-50%);width:18px;height:18px;color:var(--mut);pointer-events:none}
.tools .search input{padding-inline-start:38px;min-height:42px}
.tools select{width:auto;min-height:42px;padding-block:0}
.fcount{font-size:14px;color:var(--mut);margin-inline-start:auto}
.fchip .n{font:700 12px var(--mono);opacity:.7;margin-inline-start:6px}
.more{display:flex;justify-content:center;margin-top:26px}
.empty{padding:30px;text-align:center;border:1.5px dashed var(--line);border-radius:14px;color:var(--mut)}
.empty .btn{margin-top:14px}

/* companies wall */
.cos{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:24px}
.cos button{display:inline-flex;align-items:center;gap:8px;min-height:44px;padding:6px 14px;border-radius:12px;border:1.5px solid var(--line);background:#fff;font:800 14px Cairo,sans-serif;color:var(--ink);cursor:pointer;direction:ltr}
.cos button img{height:24px;width:auto;max-width:70px;object-fit:contain}
.cos button b{font:700 12px var(--mono);background:var(--soft);color:var(--red);border-radius:99px;padding:1px 8px}
.cos .cosmore{border-style:dashed;color:var(--red);direction:rtl}
.cos button[aria-pressed=true]{border-color:var(--red);background:var(--red);color:#fff}
.cos button[aria-pressed=true] b{background:rgba(255,255,255,.2);color:#fff}
@media(max-width:560px){.cos,#albums,.themes{flex-wrap:nowrap;overflow-x:auto;padding-bottom:6px;scrollbar-width:thin}.cos button,#albums .fchip,.themes>*{flex:none}}

/* hire card */
.hgrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:14px}
.hcard{display:flex;flex-direction:column;gap:12px;padding:18px;border-radius:16px;background:#fff;border:1px solid var(--line);box-shadow:0 10px 26px -20px rgba(0,0,0,.3)}
.hcard.ok{border-color:#e9c9c7}
.hcard header{display:flex;gap:12px;align-items:center}
.hcard .av{width:56px;height:56px}
.hcard img.av{object-fit:cover}
.hcard b{display:block;font-size:16px;line-height:1.35}
.hcard .ttl{direction:ltr;text-align:right;color:var(--red);font-weight:700;font-size:14px}
.hcard .co{display:flex;align-items:center;gap:8px;font-weight:800;direction:ltr;justify-content:flex-end}
.hcard .co img{height:22px;width:auto;max-width:80px;object-fit:contain}
.hcard .jr{display:flex;align-items:center;gap:6px;flex-wrap:wrap;font-size:13px;color:var(--mut)}
.hcard .jr s{text-decoration-color:var(--red2)}.hcard .jr .ic{width:14px;height:14px;color:var(--red2)}
.hcard footer{margin-top:auto;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;border-top:1px solid var(--line);padding-top:10px;font-size:13px;color:var(--mut)}
.hcard .tverify{margin:0}
button.tverify{border:0;background:none;padding:0;font-family:inherit;cursor:pointer;text-align:start}
button.tverify:hover{text-decoration:underline}

/* featured stories */
.cases{display:grid;grid-template-columns:repeat(auto-fill,minmax(min(100%,340px),1fr));gap:18px;margin-bottom:40px}
.case{display:grid;grid-template-rows:auto 1fr;border-radius:18px;overflow:hidden;background:var(--black);color:#fff}
.case figure{margin:0;aspect-ratio:16/10;background:#222}
.case figure img{width:100%;height:100%;object-fit:cover}
.case>div{padding:20px;display:flex;flex-direction:column;gap:10px}
.case q{font-size:18px;font-weight:700;quotes:"”" "“"}
.case small{color:#bbb}
.case .btn{align-self:flex-start;margin-top:auto}
.cstory h3{font-size:24px;font-weight:900}.cstory h4{font-size:16px;font-weight:800;color:var(--red);margin-top:18px}
.cstory p{margin-top:6px;color:var(--gray)}.cstory img{width:100%;border-radius:12px;margin:14px 0 4px}

/* feedback wall */
.themes{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:18px;align-items:center}
.themes>span{font-weight:800;margin-inline-end:6px}
.wall{columns:3 300px;column-gap:16px}
.fcard{break-inside:avoid;margin-bottom:16px;padding:18px;border-radius:16px;background:#fff;border:1px solid var(--line);display:flex;flex-direction:column;gap:12px}
.fcard.ok{border-color:#e9c9c7}
.fcard p{font-size:16px}
.fcard .shot{display:block;padding:0;border:1px solid var(--line);border-radius:10px;overflow:hidden;background:var(--soft);cursor:zoom-in;width:100%}
.fcard .shot img{width:100%;height:auto;display:block}
.fcard .shot.mini{max-height:150px}
.fcard .shot.mini img{object-fit:cover;object-position:top;max-height:150px}
.fcard footer{display:flex;gap:10px;align-items:center}
.fcard footer .av{width:42px;height:42px;font-size:14px}
.fcard footer img.av{object-fit:cover}
.fcard footer small{display:block;color:var(--mut);font-size:13px}
.fcard .tags{display:flex;flex-wrap:wrap;gap:6px}
.fcard .tags span{font-size:12px;font-weight:700;padding:2px 10px;border-radius:99px;background:var(--soft);color:var(--gray)}
.fcard .tverify{margin:0}

/* videos */
.vgrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px}
.vcard{position:relative;border:0;padding:0;border-radius:14px;overflow:hidden;aspect-ratio:4/5;background:linear-gradient(135deg,#1c1c22,#0b0b0d 60%,#3a0000);color:#fff;cursor:pointer;text-align:start;font:inherit}
.vcard img{width:100%;height:100%;object-fit:cover}
.vcard .vplay{position:absolute;inset:0;display:grid;place-items:center}
.vcard .vplay span{width:60px;height:60px;border-radius:50%;background:var(--red);display:grid;place-items:center;box-shadow:0 0 0 10px rgba(165,0,0,.3)}
.vcard .cap{position:absolute;inset:auto 0 0;padding:40px 16px 14px;background:linear-gradient(transparent,rgba(0,0,0,.85))}
.vcard .cap small{display:block;color:#ddd}
.vcard .dur{position:absolute;top:12px;inset-inline-end:12px;background:rgba(0,0,0,.7);padding:2px 8px;border-radius:6px;font:12px var(--mono);direction:ltr}

/* cohorts */
.cohorts{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:14px}
.cohort{display:flex;flex-direction:column;border:1px solid var(--line);border-radius:16px;overflow:hidden;background:#fff;cursor:pointer;text-align:start;padding:0;font:inherit;color:inherit}
.cohort figure{margin:0;aspect-ratio:16/9;background:var(--soft)}
.cohort figure img{width:100%;height:100%;object-fit:cover}
.cohort div{padding:14px 16px}.cohort b{font-size:17px}.cohort small{display:block;color:var(--mut)}

/* gallery */
.ggrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:10px}
.gitem{position:relative;border:0;padding:0;border-radius:12px;overflow:hidden;aspect-ratio:4/3;background:#222;cursor:zoom-in}
.gitem img{width:100%;height:100%;object-fit:cover;transition:transform .4s}
.gitem:hover img{transform:scale(1.04)}
.gitem span{position:absolute;inset:auto 0 0;padding:26px 12px 10px;background:linear-gradient(transparent,rgba(0,0,0,.8));color:#fff;font-size:13px;font-weight:700;text-align:start}
@media(max-width:560px){.ggrid{grid-template-columns:repeat(2,minmax(0,1fr))}.gitem span{font-size:12px}}

/* lightbox */
.lb{position:fixed;inset:0;z-index:95;background:rgba(8,8,10,.94);display:grid;grid-template-rows:auto minmax(0,1fr) auto;color:#fff;animation:fadeIn .2s}
.lb-top{display:flex;justify-content:space-between;align-items:center;padding:12px 16px;gap:10px}
.lb-top span{font:600 13px var(--mono);color:#aaa;direction:ltr}
.lb-btn{width:44px;height:44px;border-radius:50%;border:0;background:rgba(255,255,255,.12);color:#fff;display:grid;place-items:center;cursor:pointer;flex:none}
.lb-btn .ic{width:22px;height:22px}
.lb-stage{display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:center;gap:8px;padding:0 10px;min-height:0}
.lb-stage img{max-width:100%;max-height:100%;margin:auto;object-fit:contain;border-radius:8px;display:block}
.lb-stage figure{margin:0;height:100%;display:grid;place-items:center;min-height:0}
.lb-cap{padding:12px 16px calc(16px + env(safe-area-inset-bottom,0px));text-align:center;display:grid;gap:8px;justify-items:center}
.lb-cap .tverify{color:#ff8c8f;margin:0}
.lb .next .ic{transform:scaleX(1)}.lb .prev .ic{transform:scaleX(-1)}
@media(max-width:560px){.lb-stage{grid-template-columns:minmax(0,1fr)}.lb-stage .lb-btn{display:none}}

/* trainers */
.trs{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,420px),1fr));gap:18px}
.tr{display:grid;grid-template-columns:120px minmax(0,1fr);gap:18px;padding:18px;border:1px solid var(--line);border-radius:18px;background:#fff}
.tr img{width:120px;height:150px;object-fit:cover;border-radius:12px}
.tr b{font-size:19px}.tr .role{color:var(--red);font-weight:700;font-size:14px;direction:ltr;text-align:right}
.tr blockquote{margin:12px 0 0;padding:10px 14px;border-inline-start:3px solid var(--red);background:var(--soft);border-radius:0 10px 10px 0;font-size:15px}
.tr blockquote small{display:block;color:var(--mut);margin-top:4px}
.tr .chips{margin-top:10px}
@media(max-width:480px){.tr{grid-template-columns:minmax(0,1fr)}.tr img{width:100%;height:220px}}

/* share your story */
.share{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:clamp(20px,4vw,48px);align-items:start}
.share .hero-cta{margin-top:18px}
.share form{background:#fff;border:1px solid var(--line);border-radius:18px;padding:clamp(18px,3vw,28px)}
@media(max-width:860px){.share{grid-template-columns:minmax(0,1fr)}}
.consent{display:flex;gap:10px;align-items:flex-start;font-size:14px}
.consent input{width:auto;margin-top:6px;accent-color:var(--red)}
[hidden]{display:none!important}
.sr-only{position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap}
/* certificates + public polls (same content as the About page) */
.tcerts{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(210px,100%),1fr));gap:18px}
.tcert{display:flex;flex-direction:column;border:1px solid var(--line);border-radius:16px;overflow:hidden;background:#fff;color:var(--ink);transition:transform .2s,box-shadow .2s}
.tcert:hover{transform:translateY(-3px);box-shadow:0 14px 32px rgba(18,18,18,.1);color:var(--ink)}
.tcert img{width:100%;aspect-ratio:4/3;object-fit:cover;object-position:top;background:var(--wt);display:block}
.tcert div{padding:14px 16px;display:flex;flex-direction:column;gap:4px}
.tcert b{font-size:15px;font-weight:800;direction:ltr;text-align:right}
.tcert span{color:var(--mut);font-size:14px;direction:ltr;text-align:right}
.cpolls{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(300px,100%),1fr));gap:18px}
.cpoll{background:#fff;border:1px solid var(--line);border-radius:16px;padding:24px;display:flex;flex-direction:column;gap:14px}
.cpoll p{color:var(--gray);font-size:15px;line-height:1.7}
.cpoll .v{display:flex;align-items:baseline;justify-content:space-between;gap:12px}
.cpoll .v b{font-size:44px;font-weight:900;line-height:1;color:var(--red)}
.cpoll .v span{font-weight:800}
.cpoll i{display:block;height:12px;border-radius:99px;background:var(--wt);overflow:hidden}
.cpoll i s{display:block;height:100%;background:var(--red2);border-radius:99px}
.cpoll footer{display:flex;justify-content:space-between;gap:12px;font-size:14px;color:var(--mut)}
.cpoll footer a{color:var(--red);font-weight:800}
@media(prefers-reduced-motion:reduce){.tcert{transition:none}}
</style>
@endverbatim
@endpush

@section('content')
<section class="phero band"><div class="wrap">
 <div class="crumbs"><a href="/">الرئيسية</a>/<span>آراء الطلاب</span></div>
 <h1>{!! $page?->hero_title !!}</h1>
 <p>{{ $page?->hero_subtitle }}</p>
 <div class="pstats" id="pstats"></div>
 <div id="prate"></div>
 <div class="jump" id="jump"></div>
</div></section>

<section class="band soft" style="padding-block:clamp(28px,4vw,48px)"><div class="wrap">
 <div class="trust" id="trust"></div>
 <div class="fbproof" id="fbp"></div>
</div></section>

<section class="band" id="hires"><div class="wrap">
 <div class="sec-head"><div><span class="chip">Success Stories</span><h2 style="margin-top:12px">من القاعة للشركات</h2><p id="hires-sub"></p></div></div>
 <div class="cases" id="cases"></div>
 <div class="cos" id="cos" role="group" aria-label="فلتر بالشركة"></div>
 <div class="hgrid" id="hgrid"></div>
 <div class="more"><button class="btn btn-ghost sm" id="hmore" hidden>اعرض كمان</button></div>
</div></section>

@php($certs = setting('about.certs', []))
@if ($certs)
<section class="band soft" id="certs"><div class="wrap">
 <div class="sec-head"><div><span class="chip">من الكورس للشهادة</span><h2 style="margin-top:12px">{{ setting('about.certs_title') }}</h2><p>شهادات دولية حقيقية خدها متدربين عندنا. دوس على أي شهادة وهتشوفها زي ما هي.</p></div></div>
 <div class="tcerts">
@foreach ($certs as $c)
  <a class="tcert" data-proof data-cap="{{ ($c['cert'] ?? '').' · '.($c['name'] ?? '') }}" href="{{ media_url($c['proof'] ?? '') }}" target="_blank" rel="noopener"><img src="{{ media_url($c['proof'] ?? '') }}" alt="{{ $c['cert'] ?? '' }}" loading="lazy"><div><b>{{ $c['cert'] ?? '' }}</b><span>{{ $c['name'] ?? '' }}</span></div></a>
@endforeach
 </div>
</div></section>
@endif

<section class="band redband" style="padding-block:clamp(36px,5vw,56px)"><div class="wrap" style="display:flex;flex-wrap:wrap;gap:20px;align-items:center;justify-content:space-between">
 <div><h2 style="font-size:clamp(24px,3vw,36px);font-weight:900">{{ setting('testimonials.cta_title') }}</h2><p style="opacity:.9;margin-top:6px">{{ setting('testimonials.cta_text') }}</p></div>
 <div class="hero-cta" style="margin:0"><a class="btn btn-white" href="/courses">شوف الكورسات</a><a class="btn btn-ghost" id="midwa" target="_blank" rel="noopener">استشارة على واتساب</a></div>
</div></section>

<section class="band soft" id="wall"><div class="wrap">
 <div class="sec-head"><div><h2>حائط الفيدباك</h2><p>كلام الطلاب والمتابعين زي ما كتبوه على Facebook و LinkedIn و WhatsApp. دوس على اللينك اللي تحت أي رأي وهتشوف السكرين شوت الأصلي.</p></div></div>
 <div class="themes" id="themes"></div>
 <div class="tools">
  <label class="search"><span class="sr-only">دور في الفيدباك</span><span id="sic"></span><input type="search" id="q" placeholder="دور في الفيدباك: اسم، كورس، كلمة…"></label>
  <select id="fc" aria-label="الكورس"></select>
  <select id="ft" aria-label="نوع الرأي"></select>
  <select id="fy" aria-label="السنة"></select>
  <span class="fcount" id="fcount" aria-live="polite"></span>
 </div>
 <div class="wall" id="wallg"></div>
 <div class="more"><button class="btn btn-ghost sm" id="wmore" hidden>اعرض كمان</button></div>
 <div id="wnote"></div>
</div></section>

@php($polls = setting('about.polls', []))
@if ($polls)
<section class="band" id="polls"><div class="wrap">
 <div class="sec-head"><div><h2>{{ setting('about.polls_title') }}</h2><p>{{ setting('about.polls_text') }}</p></div></div>
 <div class="cpolls">
@foreach ($polls as $p)
  <div class="cpoll">
   <p>{{ $p['question'] ?? '' }}</p>
   <div class="v"><span>{{ $p['label'] ?? '' }}</span><b>{{ $p['value'] ?? '' }}%</b></div>
   <i><s style="width:{{ min(100, (int) ($p['value'] ?? 0)) }}%"></s></i>
   <footer><span>{{ $p['votes'] ?? '' }} صوت</span>@if (! empty($p['proof']))<a data-proof data-cap="{{ $p['question'] ?? '' }}" href="{{ media_url($p['proof']) }}" target="_blank" rel="noopener">شوف التصويت</a>@endif</footer>
  </div>
@endforeach
 </div>
</div></section>
@endif

<section class="band" id="videos" hidden><div class="wrap">
 <div class="sec-head"><div><h2>بالفيديو</h2><p>لحظات من التخرج والكلاس، وخريجين بنحتفل بيهم.</p></div></div>
 <div class="vgrid" id="vgrid"></div>
</div></section>

<section class="band" id="cohorts" hidden><div class="wrap">
 <div class="sec-head"><div><h2>الدفعات</h2><p>كل دفعة: صورها، واللي اتوظفوا منها، والفيدباك بتاعها.</p></div></div>
 <div class="cohorts" id="cohortg"></div>
</div></section>

<section class="band dark" id="inside"><div class="wrap">
 <div class="sec-head"><div><h2>من جوه سينيور</h2><p>القاعات، والـ Labs، والمدربين، وحفلات التخرج. صور حقيقية من عندنا، مش stock.</p></div><div class="chips" id="albums" role="group" aria-label="الألبومات"></div></div>
 <div class="ggrid" id="ggrid"></div>
 <div class="more"><button class="btn btn-ghost sm" id="gmore" hidden>اعرض كمان</button></div>
</div></section>

<section class="band" id="trainers"><div class="wrap">
 <div class="sec-head"><div><h2 id="trh">الطلاب بيقولوا إيه عن المدربين</h2><p>اللي بيشرحوا في سينيور شغالين في المجال، والطلاب بيحكوا عنهم.</p></div><a class="btn btn-ghost sm" href="/about#trainers">فريق التدريب كله</a></div>
 <div class="trs" id="trs"></div>
</div></section>

<section class="band soft" id="share"><div class="wrap share">
 <div>
  <span class="chip">خلصت كورس معانا؟</span>
  <h2 style="font-size:clamp(26px,3.4vw,40px);font-weight:900;margin-top:12px">احكيلنا تجربتك</h2>
  <p style="color:var(--mut);margin-top:10px;font-size:17px">رأيك بيساعد اللي لسه بيختار. ولو اتوظفت، ابعتلنا LinkedIn بتاعك ونحطك في قصص النجاح.</p>
  <div class="hero-cta"><a class="btn btn-red" id="sharefb" target="_blank" rel="noopener"></a><a class="btn btn-ghost" id="sharewa" target="_blank" rel="noopener"></a></div>
 </div>
 <form class="form" id="sf">
  <div class="row2"><div class="field"><label for="s-n">اسمك <i>*</i></label><input id="s-n" name="name" required autocomplete="name"></div>
   <div class="field"><label for="s-c">الكورس <i>*</i></label><select id="s-c" name="course" required></select></div></div>
  <div class="field"><label for="s-t">رأيك <i>*</i></label><textarea id="s-t" name="text" required minlength="20" placeholder="إيه أكتر حاجة فرقت معاك؟"></textarea></div>
  <div class="row2"><div class="field"><label for="s-ed">الدراسة <i>*</i></label><input id="s-ed" name="study" required maxlength="160" placeholder="مثلًا: هندسة اتصالات، جامعة القاهرة"></div>
   <div class="field"><label for="s-jb">الوظيفة الحالية <i>*</i></label><input id="s-jb" name="job" required maxlength="160" placeholder="اكتب لا أعمل في حالة عدم وجود وظيفة"></div></div>
  <div class="field"><label for="s-l">لينك LinkedIn</label><input id="s-l" name="linkedin" type="url" dir="ltr" placeholder="https://linkedin.com/in/…"></div>
  <div class="field"><label>صورتك (اختياري)</label><label class="drop"><span class="up"></span><span class="drop-name">اسحب الصورة هنا أو اضغط للاختيار</span><input type="file" name="photo" accept="image/*"></label></div>
  <label class="consent"><input type="checkbox" name="consent" required>موافق إن اسمي ورأيي وصورتي يتنشروا على موقع وصفحات Senior Academy.</label>
  <button class="btn btn-red" type="submit" style="justify-content:center">ابعت رأيك</button>
  <p class="formnote">هنراجع رأيك قبل ما يتنشر على الموقع.</p>
 </form>
</div></section>

<section class="band"><div class="wrap" style="text-align:center">
 <h2 style="font-size:clamp(26px,3.4vw,40px);font-weight:900">قصتك ممكن تبقى هنا</h2>
 <div class="hero-cta" style="justify-content:center"><a class="btn btn-red" href="/courses">ابدأ قصتك</a></div>
</div></section>
@endsection

@push('scripts')
@verbatim
<script>
{
const { ic, esc, avatar, stars, modal, sendForm, toast, wa, proofLabel, MONTHS } = UI;
const D = SD, P = window.PROOF || { feedback: [], hires: [], gallery: [], videos: [] }, C = D.contact;
const $ = s => document.querySelector(s);
const cn = id => (D.courses.find(c => c.id === id) || {}).title || '';
const uniq = a => [...new Set(a.filter(Boolean))];
const count = (a, f) => a.reduce((m, x) => { [].concat(f(x)).filter(Boolean).forEach(k => m.set(k, (m.get(k) || 0) + 1)); return m; }, new Map());
const dlabel = d => { if (!d) return ''; const [y, m] = d.split('-'); return m ? `${MONTHS[+m - 1]} ${y}` : y; };
const norm = s => String(s || '').toLowerCase().replace(/[ً-ْـ]/g, '').replace(/[أإآ]/g, 'ا').replace(/ى/g, 'ي').replace(/ة/g, 'ه');
const hname = h => h.name || 'خريج من سينيور';
/* most proofs are screenshots: they open in the lightbox and say so. A proof that is a real link still opens the post itself. */
const isShot = url => /\.(jpe?g|png|webp)(\?|$)/i.test(url);
const FROM = { facebook: ['fb', 'Facebook'], linkedin: ['li', 'LinkedIn'], whatsapp: ['wa', 'WhatsApp'], google: ['globe', 'Google'] };
const verify = (url, source, cap = '') => {
  if (!url) return '';
  if (!isShot(url)) return `<a class="tverify" href="${esc(url)}" target="_blank" rel="noopener">${proofLabel(url, source).join('')}</a>`;
  const [i, from] = FROM[source] || ['verified', ''];
  return `<button type="button" class="tverify" data-proof="${esc(url)}" data-cap="${esc(cap)}">${ic(i)}${from ? `السكرين شوت من ${from}` : 'شوف السكرين شوت'}</button>`;
};
const img = (src, alt, w, h, cls = '') => `<img src="${esc(src)}" alt="${esc(alt)}" loading="lazy" decoding="async"${w ? ` width="${w}" height="${h}"` : ''}${cls ? ` class="${cls}"` : ''}>`;
const TAGS = PAGE.tags;
const TYPES = PAGE.types;
const ALBUMS = PAGE.albums;
/* "load more" lists: render the first n, then n more per click */
function paged(grid, btn, n, items, card) {
  let shown = 0;
  const more = () => { grid.insertAdjacentHTML('beforeend', items.slice(shown, shown + n).map(card).join('')); shown += n; btn.hidden = shown >= items.length; };
  grid.innerHTML = ''; btn.onclick = more; more();
}

/* ---------- lightbox (screenshots + gallery) ---------- */
function lightbox(items, i) {
  const back = document.activeElement;
  const lb = document.createElement('div');
  lb.className = 'lb'; lb.setAttribute('role', 'dialog'); lb.setAttribute('aria-modal', 'true'); lb.setAttribute('aria-label', 'عرض الصورة');
  lb.innerHTML = `<div class="lb-top"><span></span><button class="lb-btn x" aria-label="إغلاق">${ic('x')}</button></div>
   <div class="lb-stage"><button class="lb-btn prev" aria-label="السابق">${ic('arrow')}</button><figure></figure><button class="lb-btn next" aria-label="التالي">${ic('arrow')}</button></div>
   <div class="lb-cap"></div>`;
  const show = k => {
    i = (k + items.length) % items.length; const it = items[i];
    lb.querySelector('figure').innerHTML = `<img src="${esc(it.src)}" alt="${esc(it.cap || '')}">`;
    lb.querySelector('.lb-top span').textContent = `${i + 1} / ${items.length}`;
    lb.querySelector('.lb-cap').innerHTML = `${it.cap ? `<b>${esc(it.cap)}</b>` : ''}${verify(it.proof, it.source)}`;
    lb.querySelectorAll('.prev,.next').forEach(b => b.hidden = items.length < 2);
  };
  const close = () => { lb.remove(); removeEventListener('keydown', key); back && back.focus(); };
  const key = e => { if (e.key === 'Escape') close(); if (e.key === 'ArrowLeft') show(i + 1); if (e.key === 'ArrowRight') show(i - 1); };
  lb.addEventListener('click', e => {
    if (e.target.closest('.x') || e.target === lb || e.target.classList.contains('lb-stage') || e.target.tagName === 'FIGURE') close();
    else if (e.target.closest('.next')) show(i + 1); else if (e.target.closest('.prev')) show(i - 1);
  });
  let sx = null;
  lb.addEventListener('touchstart', e => sx = e.touches[0].clientX, { passive: true });
  lb.addEventListener('touchend', e => { if (sx == null) return; const dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 50) show(dx > 0 ? i + 1 : i - 1); sx = null; });
  addEventListener('keydown', key);
  document.body.appendChild(lb); show(i); lb.querySelector('.x').focus();
  UI.track('proof_lightbox', { label: items[i].cap || '' });
}

/* every screenshot on the page opens here; next and previous go through the ones shown in the same block */
document.addEventListener('click', e => {
  const b = e.target.closest('[data-proof]'); if (!b) return;
  e.preventDefault();
  const all = [...(b.closest('.wall,.hgrid,.tcerts,.cpolls')?.querySelectorAll('[data-proof]') || [b])];
  lightbox(all.map(x => ({ src: x.dataset.proof || x.href, cap: x.dataset.cap })), all.indexOf(b));
});

/* ---------- hero numbers (all counted from the data, nothing typed by hand) ---------- */
const FBv = P.feedback.filter(f => f.proof), COS = count(P.hires, h => h.company);
/* a number shows only once it is big enough to mean something (a "1" in the hero hurts more than it helps) */
$('#pstats').innerHTML = [[FBv.length, 'رأي موثق بالسكرين شوت'], [P.hires.length, 'خريج اتوظف'], [COS.size, 'شركة اشتغلوا فيها'], [P.gallery.length, 'صورة من جوه سينيور']]
  .filter(([n]) => n >= 5).map(([n, t]) => `<div><b>${n}</b><span>${t}</span></div>`).join('');
const rated = P.feedback.filter(f => f.stars);
if (rated.length >= 10) {
  const avg = rated.reduce((s, f) => s + f.stars, 0) / rated.length;
  $('#prate').innerHTML = `<div class="prate">${stars(Math.round(avg))}<span>متوسط ${avg.toFixed(1)} من 5، محسوب من ${rated.length} تقييم موثق في الصفحة دي</span></div>`;
}
$('#jump').innerHTML = [['#hires', 'اتوظفوا فين', P.hires.length], ['#wall', 'حائط الفيدباك', P.feedback.length], ['#certs', 'الشهادات الدولية', document.querySelectorAll('#certs .tcert').length], ['#polls', 'التصويتات', document.querySelectorAll('#polls .cpoll').length], ['#videos', 'بالفيديو', P.videos.length], ['#inside', 'من جوه سينيور', P.gallery.length]]
  .filter(x => x[2]).map(([h, t]) => `<a class="btn btn-ghost sm" href="${h}">${t}</a>`).join('');

/* ---------- how we verify ---------- */
$('#trust').innerHTML = [
  [FBv.length, 'verified', 'كل رأي ومعاه أصله', 'تحت الرأي هتلاقي السكرين شوت بتاع الكومنت أو الرسالة زي ما اتكتبت. دوس عليه وقارن بنفسك.'],
  [P.hires.some(h => h.linkedin || h.proof), 'li', 'الوظايف من LinkedIn', 'الخريج اللي عليه علامة LinkedIn، دوس عليها وهتشوف وظيفته وشركته زي ما هي على أكونته.'],
  [P.gallery.length, 'users', 'صور حقيقية من عندنا', 'القاعات والمدربين والطلاب في الصور دي بتوعنا، مش صور stock.']
].filter(x => x[0]).map(([, i, t, d]) => `<div>${ic(i)}<div><b>${t}</b><p>${d}</p></div></div>`).join('');
$('#fbp').innerHTML = `<div class="fbp-head">${ic('fb')}<div><b>الفيدباك على صفحتنا الرسمية</b><small>شوف آراء الطلاب وتقييماتهم بنفسك على فيسبوك</small></div></div>
 ${C.fbPosts.filter((p, k, a) => a.findIndex(x => x.url === p.url) === k).map(p => `<a class="btn btn-ghost sm" href="${p.url}" target="_blank" rel="noopener">${ic('verified')}${esc(p.sub || p.title)}</a>`).join('')}
 <a class="btn btn-red sm" href="${C.fb}" target="_blank" rel="noopener">${ic('fb')}${esc(SITE.fbLabel)}</a>`;

/* ---------- success stories ---------- */
$('#hires-sub').innerHTML = P.hires.length ? `${P.hires.length} خريج اشتغلوا في ${COS.size} شركة، منها ${[...COS].slice(0, 4).map(([c]) => `<bdi>${esc(c)}</bdi>`).join(' و ')}.` : '';
/* a featured graduate gets the big card only when there is a story or a photo to show in it */
const featured = P.hires.filter(h => h.featured && (h.cover || h.why || h.journey || h.project || h.interview || h.quote));
$('#cases').innerHTML = featured.map((h, k) => `<article class="case">
  <figure>${h.cover ? img(h.cover, hname(h)) : ''}</figure>
  <div><small>${esc(cn(h.course))}${h.months ? ` · اتوظف بعد ${h.months} شهور` : ''}</small><b style="font-size:20px">${esc(hname(h))}</b>
   <span dir="ltr" style="text-align:right;color:#ff8c8f;font-weight:700">${esc(h.title)} @ ${esc(h.company)}</span>
   ${h.quote ? `<q>${esc(h.quote)}</q>` : ''}
   <button class="btn btn-white sm" data-case="${k}">اقرا القصة كاملة</button></div></article>`).join('');
$('#cases').hidden = !featured.length;
$('#cases').onclick = e => {
  const b = e.target.closest('[data-case]'); if (!b) return; const h = featured[+b.dataset.case];
  modal(`<div class="cstory"><h3>${esc(hname(h))}</h3><p dir="ltr" style="text-align:right;color:var(--red);font-weight:700">${esc(h.title)} @ ${esc(h.company)}</p>
   ${h.cover ? img(h.cover, hname(h)) : ''}
   ${[['before', 'كان بيشتغل إيه قبل سينيور'], ['why', 'ليه اختار سينيور'], ['journey', 'الرحلة'], ['project', 'المشروع اللي عمله'], ['interview', 'الإنترفيو'], ['quote', 'نصيحته للي بيبدأ']]
      .filter(([k]) => h[k]).map(([k, t]) => `<h4>${t}</h4><p>${esc(h[k])}</p>`).join('')}
   <div style="margin-top:16px">${verify(h.linkedin, 'linkedin')}</div></div>`).querySelector('.modal-box').classList.add('wide');
};

const hCard = h => `<article class="hcard${h.linkedin || h.proof ? ' ok' : ''}">
  <header>${avatar({ name: hname(h), img: h.photo })}<div><b>${esc(hname(h))}</b><div class="ttl">${esc(h.title)}</div></div></header>
  <div class="co">${h.logo ? img(h.logo, h.company) : ''}<span>${esc(h.company)}</span></div>
  ${h.before || h.months ? `<div class="jr">${h.before ? `<s>${esc(h.before)}</s>${ic('arrow')}<span dir="ltr">${esc(h.title)}</span>` : ''}${h.months ? `<span>· اتوظف بعد ${h.months} شهور</span>` : ''}</div>` : ''}
  <footer><span>${esc(cn(h.course))}${h.date ? ' · ' + dlabel(h.date) : ''}</span>${verify(h.linkedin || h.proof, 'linkedin', `${hname(h)} · ${h.title} @ ${h.company}`)}</footer></article>`;
/* graduates with a proof come first */
const HIRES = [...P.hires].sort((a, b) => !!(b.linkedin || b.proof) - !!(a.linkedin || a.proof));
const logoOf = co => (P.hires.find(h => h.company === co && h.logo) || {}).logo;
const COMAX = 8;
let coSel = '';
$('#cos').innerHTML = `<button aria-pressed="true" data-co="">الكل <b>${P.hires.length}</b></button>` + [...COS].sort((a, b) => b[1] - a[1])
  .map(([co, n], k) => `<button aria-pressed="false" data-co="${esc(co)}"${k >= COMAX ? ' hidden' : ''}>${logoOf(co) ? img(logoOf(co), '') : ''}${esc(co)} <b>${n}</b></button>`).join('')
  + (COS.size > COMAX ? `<button class="cosmore" data-more>كل الشركات <b>+${COS.size - COMAX}</b></button>` : '');
const drawHires = () => paged($('#hgrid'), $('#hmore'), 12, HIRES.filter(h => !coSel || h.company === coSel), hCard);
$('#cos').onclick = e => {
  const b = e.target.closest('button'); if (!b) return;
  if ('more' in b.dataset) { b.remove(); $('#cos').querySelectorAll('[hidden]').forEach(x => x.hidden = false); return; }
  coSel = b.dataset.co;
  $('#cos').querySelectorAll('button').forEach(x => x.setAttribute('aria-pressed', x === b)); drawHires();
};
drawHires();
if (!P.hires.length) $('#hires').hidden = true;
$('#midwa').href = wa('السلام عليكم، عايز أعرف أنسب كورس ليا');
$('#midwa').insertAdjacentHTML('afterbegin', ic('wa'));

/* ---------- feedback wall ---------- */
const FB = P.feedback;
const F = { q: '', course: '', type: '', year: '', tag: '' };
const opt = (v, t, n) => `<option value="${esc(v)}">${esc(t)}${n ? ` (${n})` : ''}</option>`;
const fill = (sel, all, map, label) => { $(sel).innerHTML = opt('', all) + [...map].map(([k, n]) => opt(k, label(k), n)).join(''); $(sel).hidden = map.size < 2; };
fill('#fc', 'كل الكورسات', count(FB, f => f.course), cn);
fill('#ft', 'كل الأنواع', count(FB, f => f.type), k => TYPES[k] || k);
fill('#fy', 'كل السنين', new Map([...count(FB, f => f.date && f.date.slice(0, 4))].sort((a, b) => b[0].localeCompare(a[0]))), k => k);
$('#sic').outerHTML = ic('search');
/* a theme only one person mentioned is not something "students keep talking about" */
const tagCount = [...count(FB, f => f.tags || [])].filter(([, n]) => n > 1).sort((a, b) => b[1] - a[1]);
if (tagCount.length) $('#themes').innerHTML = `<span>أكتر حاجة الطلاب بيتكلموا عنها:</span>` + tagCount.map(([t, n]) => `<button class="fchip" aria-pressed="false" data-tag="${esc(t)}"><bdi>${esc(TAGS[t] || t)}</bdi><span class="n">${n}</span></button>`).join('');
const shots = () => FB.filter(f => f.shot);
const fCard = f => {
  const k = FB.indexOf(f);
  const shot = f.shot ? `<button class="shot${f.text ? ' mini' : ''}" data-shot="${k}" aria-label="كبّر الصورة الأصلية للرأي">${img(f.shot.t, 'سكرين شوت الرأي الأصلي' + (f.name ? ' من ' + f.name : ''), f.shot.w, f.shot.h)}</button>` : '';
  return `<article class="fcard${f.proof ? ' ok' : ''}">
   ${f.stars ? stars(f.stars) : ''}${f.text ? `<p>${esc(f.text)}</p>` : ''}${shot}
   ${(f.tags || []).length ? `<div class="tags">${f.tags.map(t => `<span>${esc(TAGS[t] || t)}</span>`).join('')}</div>` : ''}
   <footer>${avatar({ name: f.name || 'طالب', img: f.photo })}<div><b>${esc(f.name || 'طالب في سينيور')}</b><small>${[f.role, cn(f.course), dlabel(f.date)].filter(Boolean).map(esc).join(' · ')}</small></div></footer>
   ${verify(f.proof, f.source, [f.name, f.role].filter(Boolean).join(' · '))}</article>`;
};
const match = f => (!F.course || f.course === F.course) && (!F.type || f.type === F.type) && (!F.year || (f.date || '').startsWith(F.year))
  && (!F.tag || (f.tags || []).includes(F.tag))
  && (!F.q || norm([f.name, f.role, f.text, cn(f.course), f.instructor, (f.tags || []).map(t => TAGS[t] || t).join(' ')].join(' ')).includes(norm(F.q)));
function drawWall() {
  const list = FB.filter(match);
  paged($('#wallg'), $('#wmore'), 18, list, fCard);
  $('#fcount').textContent = FB.length ? `${list.length} من ${FB.length}` : '';
  if (!list.length) $('#wallg').innerHTML = FB.length
    ? `<div class="empty">مفيش فيدباك بالفلتر ده. <br><button class="btn btn-ghost sm" id="wreset">امسح الفلاتر</button></div>`
    : `<div class="empty">بنجهز الفيدباك الموثق وهينزل هنا قريب.</div>`;
}
const fbLink = `<a href="${C.fb}" target="_blank" rel="noopener" style="color:var(--red);font-weight:700">صفحتنا على فيسبوك</a>`;
if (FB.length < 12) $('#wnote').innerHTML = `<p class="note">بننقل الفيدباك الموثق من ${fbLink} للصفحة دي تباعًا. لحد ما يخلص، تقدر تشوفه كله هناك.</p>`;
let qt;
$('#q').oninput = e => { clearTimeout(qt); qt = setTimeout(() => { F.q = e.target.value.trim(); drawWall(); }, 200); };
[['#fc', 'course'], ['#ft', 'type'], ['#fy', 'year']].forEach(([s, k]) => $(s).onchange = e => { F[k] = e.target.value; drawWall(); });
$('#themes').onclick = e => {
  const b = e.target.closest('[data-tag]'); if (!b) return; F.tag = F.tag === b.dataset.tag ? '' : b.dataset.tag;
  $('#themes').querySelectorAll('[data-tag]').forEach(x => x.setAttribute('aria-pressed', x.dataset.tag === F.tag)); drawWall();
};
$('#wall').addEventListener('click', e => {
  if (e.target.closest('#wreset')) {
    Object.keys(F).forEach(k => F[k] = ''); $('#q').value = ''; ['#fc', '#ft', '#fy'].forEach(s => $(s).value = '');
    $('#themes').querySelectorAll('[data-tag]').forEach(x => x.setAttribute('aria-pressed', 'false')); drawWall(); return;
  }
  const s = e.target.closest('[data-shot]'); if (!s) return;
  const list = shots(), f = FB[+s.dataset.shot];
  lightbox(list.map(x => ({ src: x.shot.f, cap: [x.name, cn(x.course)].filter(Boolean).join(' · '), proof: x.proof, source: x.source })), list.indexOf(f));
});
drawWall();

/* ---------- videos ---------- */
if (P.videos.length) {
  $('#videos').hidden = false;
  $('#vgrid').innerHTML = P.videos.map((v, k) => `<button class="vcard" data-v="${k}">${v.poster ? img(v.poster, v.title) : ''}
    <span class="vplay"><span>${ic('play')}</span></span>${v.duration ? `<span class="dur">${esc(v.duration)}</span>` : ''}
    <span class="cap"><b>${esc(v.title)}</b><small>${[v.name, cn(v.course)].filter(Boolean).map(esc).join(' · ')}</small></span></button>`).join('');
  $('#vgrid').onclick = e => {
    const b = e.target.closest('[data-v]'); if (!b) return; const v = P.videos[+b.dataset.v];
    modal(`<h3 style="font-size:20px;font-weight:800;padding-inline-end:40px">${esc(v.title)}</h3>${UI.videoPlayer(v.url, v.title, v.poster)}`).querySelector('.modal-box').classList.add('wide');
    UI.track('video_play', { label: v.title });
  };
}

/* ---------- cohorts (grouped by the "cohort" column) ---------- */
const cohorts = uniq([...P.hires, ...FB, ...P.gallery].map(x => x.cohort));
if (cohorts.length) {
  $('#cohorts').hidden = false;
  const of = (list, c) => list.filter(x => x.cohort === c);
  $('#cohortg').innerHTML = cohorts.map((c, k) => {
    const pic = of(P.gallery, c)[0], H = of(P.hires, c).length, Fn = of(FB, c).length;
    return `<button class="cohort" data-c="${k}"><figure>${pic ? img(pic.img.t, c) : ''}</figure><div><b>${esc(c)}</b>
     <small>${[H && `${H} اتوظفوا`, Fn && `${Fn} فيدباك`, of(P.gallery, c).length && `${of(P.gallery, c).length} صورة`].filter(Boolean).join(' · ')}</small></div></button>`;
  }).join('');
  $('#cohortg').onclick = e => {
    const b = e.target.closest('[data-c]'); if (!b) return; const c = cohorts[+b.dataset.c];
    const G = of(P.gallery, c), H = of(P.hires, c), Fc = of(FB, c);
    const m = modal(`<h3 style="font-size:22px;font-weight:900">${esc(c)}</h3>
      ${G.length ? `<div class="ggrid" style="margin-top:14px">${G.map((g, j) => `<button class="gitem" data-g="${j}">${img(g.img.t, g.caption || c)}</button>`).join('')}</div>` : ''}
      ${H.length ? `<h4 style="margin:18px 0 10px;font-weight:800">اتوظفوا</h4><div class="hgrid">${H.map(hCard).join('')}</div>` : ''}
      ${Fc.length ? `<h4 style="margin:18px 0 10px;font-weight:800">قالوا إيه</h4><div class="wall" style="columns:2 260px">${Fc.map(fCard).join('')}</div>` : ''}`);
    m.querySelector('.modal-box').classList.add('wide');
    m.addEventListener('click', ev => { const g = ev.target.closest('[data-g]'); if (g) lightbox(G.map(x => ({ src: x.img.f, cap: x.caption })), +g.dataset.g); });
  };
}

/* ---------- gallery ---------- */
let alb = '';
const AC = count(P.gallery, g => g.album);
$('#albums').innerHTML = `<button class="fchip" aria-pressed="true" data-a=""><bdi>الكل</bdi><span class="n">${P.gallery.length}</span></button>` +
  Object.keys(ALBUMS).filter(a => AC.has(a)).map(a => `<button class="fchip" aria-pressed="false" data-a="${a}"><bdi>${ALBUMS[a]}</bdi><span class="n">${AC.get(a)}</span></button>`).join('');
const gList = () => P.gallery.filter(g => !alb || g.album === alb);
const drawGallery = () => paged($('#ggrid'), $('#gmore'), 16, gList(), g => `<button class="gitem" data-g="${P.gallery.indexOf(g)}">${img(g.img.t, g.caption || ALBUMS[g.album], g.img.w, g.img.h)}${g.caption ? `<span>${esc(g.caption)}</span>` : ''}</button>`);
$('#albums').onclick = e => {
  const b = e.target.closest('[data-a]'); if (!b) return; alb = b.dataset.a;
  $('#albums').querySelectorAll('[data-a]').forEach(x => x.setAttribute('aria-pressed', x === b)); drawGallery();
};
$('#ggrid').onclick = e => {
  const b = e.target.closest('[data-g]'); if (!b) return; const list = gList();
  lightbox(list.map(g => ({ src: g.img.f, cap: [g.caption, ALBUMS[g.album]].filter(Boolean).join(' · ') })), list.indexOf(P.gallery[+b.dataset.g]));
};
drawGallery();
if (!P.gallery.length) $('#inside').hidden = true;

/* ---------- trainers + what students say about them ---------- */
const plain = n => norm(n).replace(/^م\.?\s*/, '').replace(/^(مهندس|eng\.?)\s*/, '');
/* only trainers with a real photo or real feedback about them: this page shows proof, not placeholders */
const aboutT = t => FB.filter(f => f.instructor && plain(f.instructor) === plain(t.name) && f.text);
const TR = D.trainers.filter(t => t.img || aboutT(t).length);
$('#trs').innerHTML = TR.map(t => {
  /* a short review about the trainer, not the one that already opens the wall */
  const about = aboutT(t), q = about.find(f => f !== FB[0] && f.type === 'instructor' && f.text.length <= 180) || about[0];
  return `<article class="tr">${t.img ? img(t.img, t.name) : avatar(t)}<div><b>${esc(t.name)}</b><div class="role">${esc(t.role)}</div>
    <div class="chips">${(t.tags || []).map(x => `<span class="chip" dir="ltr">${esc(x)}</span>`).join('')}</div>
    ${q ? `<blockquote>${esc(q.text.length > 180 ? q.text.slice(0, 180) + '…' : q.text)}<small>${esc(q.name || '')}${about.length > 1 ? ` · و${about.length - 1} رأي تاني` : ''}</small></blockquote>` : ''}
    </div></article>`;
}).join('');
if (TR.length === 1) $('#trh').textContent = `الطلاب بيقولوا إيه عن ${TR[0].name}`;
if (!TR.length) $('#trainers').hidden = true;

/* ---------- share your story ---------- */
$('#s-c').innerHTML = opt('', 'اختار') + D.courses.map(c => opt(c.id, c.title)).join('') + opt('other', 'كورس تاني');
$('#sharefb').href = C.fb; $('#sharefb').innerHTML = ic('fb') + 'اكتب رأيك على فيسبوك';
$('#sharewa').href = wa('السلام عليكم، دي تجربتي مع Senior Academy: '); $('#sharewa').innerHTML = ic('wa') + 'ابعته على واتساب';
document.querySelector('#sf .up').innerHTML = ic('upload');
sendForm($('#sf'), 'testimonial', () => { $('#sf').reset(); $('#sf .drop-name').textContent = 'اسحب الصورة هنا أو اضغط للاختيار'; toast('شكرًا! رأيك وصلنا، وهنراجعه وننشره قريب.'); });
}
</script>
@endverbatim
@endpush
