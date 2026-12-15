@extends('site.layout')

@section('content')
<section class="phero band"><div class="wrap">
 <div class="crumbs"><a href="/">الرئيسية</a>/<span>بدوّر على شغل</span></div>
 <h1>{!! $page?->hero_title !!}</h1>
 <p>{{ $page?->hero_subtitle }}</p>
</div></section>

<section class="band soft"><div class="wrap split">
 <div>
  <h2 style="font-size:28px;font-weight:900">إزاي بنساعدك</h2>
  <ol class="route" id="route"></ol>
  <div class="perks" id="perks"></div>
  <a class="btn btn-ghost" href="/jobs" style="color:var(--ink)">شوف الوظائف المتاحة</a>
 </div>
 <div class="panel">
  <form class="form" id="f">
   <h3>بياناتك</h3>
   <div class="row2"><div class="field"><label for="s-n">الاسم بالكامل <i>*</i></label><input id="s-n" name="name" required autocomplete="name"></div>
    <div class="field"><label for="s-p">الموبايل / واتساب <i>*</i></label><input id="s-p" name="phone" type="tel" dir="ltr" required></div></div>
   <div class="row2"><div class="field"><label for="s-e">الإيميل <i>*</i></label><input id="s-e" name="email" type="email" dir="ltr" required></div>
    <div class="field"><label for="s-c">المحافظة</label><select id="s-c" name="city">@foreach (setting('forms.seeker_cities', []) as $o)<option>{{ $o }}</option>@endforeach</select></div></div>
   <div class="row2"><div class="field"><label for="s-ed">الدراسة <i>*</i></label><input id="s-ed" name="study" required maxlength="160" placeholder="مثلًا: هندسة اتصالات، جامعة القاهرة"></div>
    <div class="field"><label for="s-jb">الوظيفة الحالية <i>*</i></label><input id="s-jb" name="current_job" required maxlength="160" placeholder="اكتب لا أعمل في حالة عدم وجود وظيفة"></div></div>
   <div class="row2"><div class="field"><label for="s-r">الوظيفة المستهدفة <i>*</i></label><select id="s-r" name="role" required><option value="">اختار</option>@foreach (setting('forms.seeker_roles', []) as $o)<option>{{ $o }}</option>@endforeach</select></div>
    <div class="field"><label for="s-y">سنين الخبرة</label><select id="s-y" name="years">@foreach (setting('forms.seeker_experience', []) as $o)<option>{{ $o }}</option>@endforeach</select></div></div>
   <fieldset class="field"><legend>المهارات</legend><div class="checks" id="sk"></div></fieldset>
   <fieldset class="field"><legend>نظام العمل المفضل</legend><div class="checks">@foreach (setting('forms.seeker_work_modes', []) as $m)<label><input type="checkbox" name="work_modes[]" value="{{ $m }}" @checked($m !== 'Onsite')>{{ $m }}</label>@endforeach</div></fieldset>
   <div class="field"><label for="s-l">LinkedIn أو GitHub</label><input id="s-l" name="link" dir="ltr" placeholder="https://"></div>
   <div class="field"><label>الـ CV <i>*</i></label><label class="drop"><span class="up"></span><span class="drop-name">اسحب الملف هنا أو اضغط للاختيار</span><input type="file" name="cv" accept=".pdf,.doc,.docx" required></label></div>
   <label class="checks" style="font-weight:600"><input type="checkbox" name="student"> أنا من خريجي أو طلاب Senior Academy</label>
   <button class="btn btn-red" type="submit" style="justify-content:center">سجّل الـ CV</button>
   <p class="formnote">{{ setting('forms.demo_note') }}</p>
  </form>
 </div>
</div></section>
@endsection

@push('scripts')
@verbatim
<script>
{
const { ic, esc, sendForm } = UI; const $ = s => document.querySelector(s);
$('#route').innerHTML = PAGE.steps
  .map(([i, t, d]) => `<li><span class="ri">${ic(i)}</span><div><b>${esc(t)}</b><p>${esc(d)}</p></div></li>`).join('');
$('#perks').innerHTML = PAGE.perks
  .map(([i, t, d]) => `<div class="perk">${ic(i)}<div><b>${esc(t)}</b><span>${esc(d)}</span></div></div>`).join('');
$('#sk').innerHTML = PAGE.skills.map(s => `<label><input type="checkbox" name="skills[]" value="${esc(s)}">${esc(s)}</label>`).join('');
document.querySelector('.up').innerHTML = ic('upload');
sendForm($('#f'), 'job_seeker', d => { $('#f').innerHTML = `<div class="done"><span class="ok">${ic('check')}</span><h3>تم تسجيلك يا ${esc(d.name.split(' ')[0])}</h3><p>هنراجع الـ CV ونتواصل معاك على <b dir="ltr">${esc(d.phone)}</b> لما يظهر ترشيح مناسب لـ <span dir="ltr">${esc(d.role)}</span>.</p><a class="btn btn-red" href="/jobs">شوف الوظائف المتاحة</a></div>`; });
}
</script>
@endverbatim
@endpush
