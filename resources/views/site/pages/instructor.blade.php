@extends('site.layout')

@push('head')
@verbatim
<style>
.ihero{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:clamp(24px,4vw,56px);align-items:center}
.ihero img{width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:18px;display:block;border:1px solid var(--dl)}
@media(max-width:860px){.ihero{grid-template-columns:minmax(0,1fr)}}
</style>
@endverbatim
@endpush

@section('content')
<section class="phero band"><div class="wrap ihero">
 <div>
  <div class="crumbs"><a href="/">الرئيسية</a>/<span>سجّل كمحاضر</span></div>
  <h1>{!! $page?->hero_title !!}</h1>
  <p>{{ $page?->hero_subtitle }}</p>
  <div class="hero-cta"><a class="btn btn-red" href="#apply">قدّم دلوقتي</a></div>
 </div>
 <img src="/assets/photos/efe-9.jpg" alt="محاضر مع متدرب في Senior Academy">
</div></section>

<section class="band soft" id="apply"><div class="wrap split">
 <div>
  <h2 style="font-size:28px;font-weight:900">ليه تدرّس مع Senior</h2>
  <div class="perks" id="perks"></div>
  <h2 style="font-size:28px;font-weight:900;margin-top:10px">خطوات الانضمام</h2>
  <ol class="route" id="route"></ol>
 </div>
 <div class="panel">
  <form class="form" id="f">
   <h3>بيانات المحاضر</h3>
   <div class="row2"><div class="field"><label for="i-n">الاسم بالكامل <i>*</i></label><input id="i-n" name="name" required autocomplete="name"></div>
    <div class="field"><label for="i-p">الموبايل / واتساب <i>*</i></label><input id="i-p" name="phone" type="tel" dir="ltr" required></div></div>
   <div class="row2"><div class="field"><label for="i-e">الإيميل <i>*</i></label><input id="i-e" name="email" type="email" dir="ltr" required></div>
    <div class="field"><label for="i-t">الوظيفة الحالية <i>*</i></label><input id="i-t" name="title" required maxlength="160" placeholder="اكتب لا أعمل في حالة عدم وجود وظيفة"></div></div>
   <div class="field"><label for="i-ed">الدراسة <i>*</i></label><input id="i-ed" name="study" required maxlength="160" placeholder="مثلًا: هندسة اتصالات، جامعة القاهرة"></div>
   <div class="row2"><div class="field"><label for="i-y">سنين الخبرة <i>*</i></label><select id="i-y" name="years" required><option value="">اختار</option>@foreach (setting('forms.instructor_experience', []) as $o)<option>{{ $o }}</option>@endforeach</select></div>
    <div class="field"><label for="i-x">خبرة تدريس سابقة؟</label><select id="i-x" name="teaching">@foreach (setting('forms.instructor_teaching', []) as $o)<option>{{ $o }}</option>@endforeach</select></div></div>
   <fieldset class="field"><legend>عايز تدرّس إيه؟ <i style="color:var(--red);font-style:normal">*</i></legend><div class="checks" id="tr"></div>
    <input id="i-o" name="topics_other" dir="rtl" maxlength="160" aria-label="مجالات تانية (Others)" placeholder="مجال تاني؟ اكتبه هنا (Others)" style="margin-top:10px"></fieldset>
   <div class="field"><label for="i-c">الشهادات</label><input id="i-c" name="certs" dir="ltr" placeholder="CKA, AWS SAA, RHCSA ..."></div>
   <fieldset class="field"><legend>النظام المناسب</legend><div class="checks">@foreach (setting('forms.instructor_modes', []) as $m)<label><input type="checkbox" name="modes[]" value="{{ $m }}" @checked($loop->first)>{{ $m }}</label>@endforeach</div></fieldset>
   <div class="field"><label for="i-v">لينك لفيديو شرح أو محاضرة سابقة</label><input id="i-v" name="video" dir="ltr" placeholder="https://"></div>
   <div class="field"><label>الـ CV <i>*</i></label><label class="drop"><span class="up"></span><span class="drop-name">اسحب الملف هنا أو اضغط للاختيار</span><input type="file" name="cv" accept=".pdf,.doc,.docx" required></label></div>
   <div class="field"><label for="i-m">قولنا عن نفسك في سطرين</label><textarea id="i-m" name="about"></textarea></div>
   <button class="btn btn-red" type="submit" style="justify-content:center">ابعت الطلب</button>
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
$('#perks').innerHTML = PAGE.perks
  .map(([i, t, d]) => `<div class="perk">${ic(i)}<div><b>${esc(t)}</b><span>${esc(d)}</span></div></div>`).join('');
$('#route').innerHTML = PAGE.steps
  .map(([i, t, d]) => `<li><span class="ri">${ic(i)}</span><div><b>${esc(t)}</b><p>${esc(d)}</p></div></li>`).join('');
$('#tr').innerHTML = PAGE.topics.map(s => `<label><input type="checkbox" name="topics[]" value="${esc(s)}">${esc(s)}</label>`).join('');
document.querySelector('.up').innerHTML = ic('upload');
$('#f').addEventListener('submit', e => { if (!$('#tr').querySelector(':checked') && !$('#i-o').value.trim()) { e.preventDefault(); e.stopImmediatePropagation(); UI.toast('اختار مجال تدريس واحد على الأقل'); } }, true);
sendForm($('#f'), 'instructor', d => { $('#f').innerHTML = `<div class="done"><span class="ok">${ic('check')}</span><h3>شكرًا يا ${esc(d.name.split(' ')[0])}</h3><p>فريق التدريب هيراجع طلبك ويحدد معاك ميعاد المقابلة التقنية على <b dir="ltr">${esc(d.phone)}</b>.</p></div>`; });
}
</script>
@endverbatim
@endpush
