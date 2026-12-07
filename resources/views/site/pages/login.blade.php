@extends('site.layout')

@push('head')
@verbatim
<style>
.lg{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,6fr);min-height:calc(100svh - 70px)}
.lg-side{background:var(--black);color:#fff;position:relative;overflow:hidden;display:grid;align-content:center;gap:20px}
.lg-side::before{content:"";position:absolute;inset:0;background:radial-gradient(60% 60% at 30% 20%,rgba(165,0,0,.4),transparent 70%)}
.lg-side>*{position:relative}
.lg-side .inf{width:min(220px,50vw)}
.lg-side h1{font-size:clamp(30px,3.6vw,46px);font-weight:900}
.lg-side p{color:#c9c5c5;font-size:17px;max-width:40ch}
.lg-main{display:grid;place-items:center;background:var(--soft)}
.lg-main .panel{width:min(440px,100%)}
@media(max-width:860px){.lg{grid-template-columns:minmax(0,1fr)}.lg-side{padding-block:40px}}
.pw{position:relative}
.pw button{position:absolute;inset-inline-end:8px;top:50%;transform:translateY(-50%);background:none;border:0;color:var(--mut);font:600 14px Cairo;cursor:pointer;padding:6px}
.dash-top{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px;margin-bottom:26px}
.dash-top h1{font-size:clamp(26px,3vw,36px);font-weight:900}
.dgrid{display:grid;grid-template-columns:minmax(0,8fr) minmax(0,4fr);gap:20px}
@media(max-width:900px){.dgrid{grid-template-columns:minmax(0,1fr)}}
.mc{display:grid;grid-template-columns:52px minmax(0,1fr) auto;gap:16px;align-items:center;padding:18px;border:1px solid var(--line);border-radius:14px;background:#fff;margin-bottom:12px}
.mc .ci{width:52px;height:52px;border-radius:12px;background:var(--black);color:#fff;display:grid;place-items:center}
.mc .bar{height:8px;border-radius:8px;background:#eee;margin-top:8px;overflow:hidden}
.mc .bar i{display:block;height:100%;background:var(--red)}
.mc small{color:var(--mut)}
.mc .pc{font-size:22px;font-weight:900;color:var(--red)}
.nextc{background:var(--red);color:#fff;border-radius:16px;padding:22px;margin-bottom:16px}
.nextc b{font-size:22px;display:block;margin:6px 0}
.lab{background:var(--black);color:#ddd;border-radius:16px;padding:18px;font:13px/1.8 var(--mono);direction:ltr}
.lab .ok{color:#7fe0a0}.lab .w{color:#ffcc66}
.todo{list-style:none;padding:0;margin:0;display:grid;gap:10px}
.todo li{display:flex;gap:10px;align-items:center;padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:#fff}
.todo input{width:20px;height:20px;accent-color:var(--red)}
</style>
@endverbatim
@endpush

@section('content')
<div id="auth" class="lg">
 <div class="lg-side band"><span id="inf"></span><h1>{!! $page?->hero_title !!}</h1><p>{{ $page?->hero_subtitle }}</p></div>
 <div class="lg-main band">
  <div class="panel">
   <form class="form" id="f">
    <h3>{{ setting('general.login_label') }}</h3>
    <div class="field"><label for="l-e">الإيميل أو رقم الموبايل</label><input id="l-e" name="user" required dir="ltr" autocomplete="username"></div>
    <div class="field"><label for="l-p">كلمة السر</label><div class="pw"><input id="l-p" name="pass" type="password" required dir="ltr" autocomplete="current-password"><button type="button" id="eye">إظهار</button></div></div>
    <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;font-size:14px"><label class="checks" style="font-weight:600"><input type="checkbox" checked> افتكرني</label><a href="#" id="forgot" style="color:var(--red);font-weight:700">نسيت كلمة السر؟</a></div>
    <button class="btn btn-red" type="submit" style="justify-content:center">دخول</button>
    <p class="formnote">نسخة تجريبية: أي بيانات هتدخلك على لوحة طالب نموذجية.</p>
    <p style="font-size:15px">مش مسجل؟ <a href="/courses" style="color:var(--red);font-weight:700">احجز في دفعة</a></p>
   </form>
  </div>
 </div>
</div>
<div id="dash" hidden></div>
@endsection

@push('scripts')
@verbatim
<script>
{
const { ic, esc, infinity, demoForm, toast, fmtDate } = UI; const D = SD; const $ = s => document.querySelector(s);
$('#inf').innerHTML = infinity();
$('#eye').onclick = () => { const p = $('#l-p'); const s = p.type === 'password'; p.type = s ? 'text' : 'password'; $('#eye').textContent = s ? 'إخفاء' : 'إظهار'; };
$('#forgot').onclick = e => { e.preventDefault(); toast('هيتبعتلك لينك تغيير كلمة السر على الإيميل المسجل'); };
demoForm($('#f'), d => {
  const name = d.user.includes('@') ? d.user.split('@')[0] : 'يا بطل';
  const byId = id => D.courses.find(c => c.id === id);
  const my = [[byId('devops-diploma'), 62, 'Stage 6: Swarm & Kubernetes'], [byId('kubernetes'), 35, 'Workloads & scheduling'], [byId('rhcsa'), 100, 'خلصت المسار']];
  /* next lecture: always a few days ahead of today, so the demo never shows a past date */
  const next = new Date(); next.setDate(next.getDate() + 3);
  const nextIso = `${next.getFullYear()}-${String(next.getMonth() + 1).padStart(2, '0')}-${String(next.getDate()).padStart(2, '0')}`;
  $('#auth').hidden = true; $('#dash').hidden = false;
  $('#dash').innerHTML = `<section class="band soft" style="min-height:80svh"><div class="wrap">
   <div class="dash-top"><div><small style="color:var(--mut)">لوحة الطالب</small><h1>أهلًا ${esc(name)}</h1></div><button class="btn btn-ghost sm" id="out" style="color:var(--ink)">تسجيل خروج</button></div>
   <div class="dgrid"><div>
    <h2 style="font-size:20px;font-weight:800;margin-bottom:12px">مساراتي</h2>
    ${my.map(([c, p, n]) => `<a class="mc" href="/courses#${c.id}"><span class="ci">${ic(c.icon)}</span><div><b>${esc(c.title)}</b><small style="display:block" dir="ltr">${esc(n)}</small><div class="bar"><i style="width:${p}%"></i></div></div><span class="pc">${p}%</span></a>`).join('')}
    <h2 style="font-size:20px;font-weight:800;margin:24px 0 12px">مهام الأسبوع</h2>
    <ul class="todo"><li><input type="checkbox" checked aria-label="تم"><span>Lab: Deploy app with Helm chart</span></li><li><input type="checkbox" aria-label="تم"><span>Quiz: Services & Ingress</span></li><li><input type="checkbox" aria-label="تم"><span>ارفع مشروع الأسبوع على GitHub</span></li></ul>
   </div><div>
    <div class="nextc"><small>المحاضرة الجاية</small><b>Kubernetes Networking</b><span>${fmtDate(nextIso, { weekday: 'long', day: 'numeric', month: 'long' })} · <span dir="ltr">7:00 PM</span></span><a class="btn btn-white sm" href="#" style="margin-top:14px" onclick="event.preventDefault()">دخول القاعة</a></div>
    <div class="lab"><div style="color:#fff;font-weight:700;margin-bottom:6px">my-lab · eu-central-1</div><div>$ kubectl get nodes</div><div class="ok">node-1 Ready · node-2 Ready · node-3 Ready</div><div>$ kubectl get pods -n shop</div><div class="ok">checkout-7d9f 1/1 Running</div><div class="w">cart-5c2a 0/1 CrashLoopBackOff</div></div>
   </div></div></div></section>`;
  $('#out').onclick = () => { $('#dash').hidden = true; $('#auth').hidden = false; $('#f').reset(); };
});
}
</script>
@endverbatim
@endpush
