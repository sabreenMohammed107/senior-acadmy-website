{{-- The scholarships with EFE-Egypt. The thread of the page: the graduation photo has an empty place, and the form fills it with the visitor's name.
     Tracks, questions and settings come from App\Support\Scholarships; every photo is from the 2025 and 2026 cohorts. --}}
@extends('site.layout')

@php
    use App\Http\Controllers\Site\FormController;
    use App\Support\Scholarships;

    $tracks = Scholarships::listed();
    $open = array_values(array_filter(array_keys($tracks), fn ($k) => Scholarships::isOpen($k)));
    $options = FormController::SCHOLARSHIP;
    $fee = number_format(Scholarships::adminFee());
    $deposit = number_format(Scholarships::deposit());
    $wa = Scholarships::whatsapp();
    $a = fn (string $f) => asset('assets/scholarships/'.$f);
    // a photo in its two sizes, with its width and height so the page does not jump while it loads
    $pic = function (string $name, string $alt, string $sizes = '(max-width:760px) 92vw, 700px', bool $eager = false) use ($a) {
        [$w, $h] = getimagesize(public_path("assets/scholarships/{$name}.webp"));
        [$sw] = getimagesize(public_path("assets/scholarships/{$name}-sm.webp"));
        $load = $eager ? 'fetchpriority="high"' : 'loading="lazy" decoding="async"';

        return new \Illuminate\Support\HtmlString(
            "<img src=\"{$a($name.'.webp')}\" srcset=\"{$a($name.'-sm.webp')} {$sw}w, {$a($name.'.webp')} {$w}w\" sizes=\"{$sizes}\" width=\"{$w}\" height=\"{$h}\" alt=\"".e($alt)."\" {$load}>"
        );
    };
    // a question with a few answers, all in sight
    $pills = fn (string $name, string $label, string $note = '') => new \Illuminate\Support\HtmlString(
        '<fieldset class="field"><legend>'.e($label).' <i>*</i>'.($note ? '<small>'.e($note).'</small>' : '').'</legend><div class="sc-pills">'
        .collect($options[$name])->map(fn ($o) => "<label><input type=\"radio\" name=\"{$name}\" value=\"".e($o).'" required><span>'.e($o).'</span></label>')->join('').'</div></fieldset>'
    );
    $upload = fn (string $name, string $label, string $note, string $accept, int $mb) => new \Illuminate\Support\HtmlString(
        "<div class=\"field\"><label for=\"sc-{$name}\">".e($label)." <i>*</i></label><label class=\"drop\"><span data-ic=\"up\"></span><span><b class=\"drop-name\">اضغط لاختيار الملف</b><small>".e($note)."</small></span>"
        ."<input id=\"sc-{$name}\" type=\"file\" name=\"{$name}\" accept=\"{$accept}\" data-mb=\"{$mb}\" required></label></div>"
    );
    $steps = ['المنحة وبياناتك', 'التواصل والسكن', 'الدراسة والشغل', 'عنك وملفاتك'];
    // company, name, role, cohort, the LinkedIn screenshot in assets/proof: only people who announced the job themselves
    $stories = [
        ['Suez Canal Bank', 'Mahmoud Mohamed Said', 'Junior DevOps Engineer', 'دفعة 2025', 'mahmoud-said'],
        ['SalamDev, Canada', 'Nardeen Hishmat', 'DevOps Engineer (Remote)', 'دفعة 2025', 'nardeen-hishmat'],
        ['Huawei', 'Ahmad Heggy', 'IT Infrastructure Engineer', 'دفعة 2025', 'ahmad-heggy'],
        ['Huawei', 'Bassant Mohy', 'Operations Engineer', 'دفعة 2025', 'bassant-mohy'],
        ['Systems Limited', 'Mennat-Allah Khaled', 'DevOps Engineer', 'دفعة 2026', 'mennatallah-khaled'],
        ['Obelion.ai', 'Mohamed Abouseada', 'DevOps Engineer', 'دفعة 2025', 'mohamed-abouseada'],
        ['Tuba', 'Amr Fouda', 'DevOps Engineer', 'دفعة 2025', 'amr-fouda'],
        ['Speaktotech', 'Abdalah Ayman', 'IT Support Engineer', 'دفعة 2026', 'abdalah-ayman'],
    ];
    $checks = [
        ['سني من 18 لـ 30', null],
        ['خريج تخصص تقني', 'حاسبات، هندسة، اتصالات أو ما يعادلها'],
        ['ساكن في القاهرة أو الجيزة', 'أو تقدر تاخد سكن في القاهرة طول المنحة'],
        ['متفرغ تمامًا طول المنحة', 'مش شغال، وأقدر أحضر 90% من الأيام على الأقل'],
        ['عندي لابتوب شخصي', 'بمواصفات تنفع للمنحة اللي اخترتها'],
        ['موقفي من التجنيد واضح', 'للشباب. البنات يعلّموا عليها على طول'],
    ];
    $clips = [
        ['story-exam', 'الامتحان العملي في القاعة'],
        ['story-cake', 'احتفال الدفعة مع م. جمال'],
        ['story-present', 'عرض مشاريع System Admin، 2026'],
    ];
@endphp

@push('head')
<link rel="stylesheet" href="{{ asset('assets/css/scholarships.css') }}?v={{ filemtime(public_path('assets/css/scholarships.css')) }}">
<link rel="preload" as="image" href="{{ $a('hero.webp') }}" imagesrcset="{{ $a('hero-sm.webp') }} 900w, {{ $a('hero.webp') }} 1800w" imagesizes="(max-width:760px) 160vw, 1100px">
@endpush

@section('content')
<main class="sc">

<section class="sc-hero"><div class="wrap">
 <div class="sc-lock">
  <img class="lg-d" src="{{ media_url(setting('general.logo_white')) }}" alt="Senior Academy"><img class="lg-l" src="{{ media_url(setting('general.logo_dark')) }}" alt="Senior Academy">
  <i></i>
  <img class="efe efe-c" src="{{ $a('efe-logo.png') }}" width="452" height="210" alt="EFE-Egypt, Education For Employment"><img class="efe efe-w" src="{{ $a('efe-logo-white.png') }}" width="452" height="210" alt="EFE-Egypt, Education For Employment">
 </div>
 <div class="sc-top">
  <h1><small>منح {{ Scholarships::names() }} ممولة بالكامل بالتعاون مع EFE-Egypt</small>صورة التخرج الجاية ناقصها حد. يمكن إنت؟</h1>
  <div>
   <p class="sc-lead">أسابيع تدريب كاملة جوه القاعة، ومشاريع بإيدك، وشهادة ترفعها قدام الكل. التدريب ممول، والالتزام عليك.</p>
   <div class="sc-cta"><a class="btn btn-red" href="#apply">قدّم على المنحة</a><a class="btn wa-btn" href="{{ $wa }}" target="_blank" rel="noopener" data-label="منح: الهيرو"><span data-ic="wa"></span>اسألنا على واتساب</a></div>
   <p class="sc-fee">رسوم إدارية {{ $fee }} جنيه، وتأمين جدية {{ $deposit }} جنيه بيرجعلك في الآخر. <a href="#money">التفاصيل</a></p>
  </div>
 </div>
 <div class="sc-wall">
  <figure class="sc-shot">{{ $pic('hero', 'خريجو منحة DevOps مع EFE-Egypt و Senior Academy رافعين شهاداتهم في حفل التخرج، ديسمبر 2025', '(max-width:760px) 160vw, 1100px', true) }}<figcaption>دفعة DevOps، ديسمبر 2025</figcaption></figure>
  <a class="sc-gap" href="#apply"><svg viewBox="0 0 80 96" fill="none" stroke="currentColor" stroke-width="3" stroke-dasharray="6 5" stroke-linecap="round" aria-hidden="true"><circle cx="40" cy="28" r="18"/><path d="M6 94c0-24 13-38 34-38s34 14 34 38"/></svg><b>مكانك هنا</b><span>في صورة دفعتك</span></a>
 </div>
</div></section>

<div id="tracks">
@foreach ($tracks as $key => $t)
@php($on = in_array($key, $open, true))
<section class="band sc-t{{ $loop->first ? ' ink' : ($loop->even ? ' alt' : '') }}" id="{{ $key }}"><div class="wrap">
 <div class="sc-t-top">
  <div class="tx">
   <span class="sc-st{{ $on ? ' go' : '' }}">{{ $on ? 'التقديم مفتوح دلوقتي' : 'سجّل اهتمامك بالدفعة الجاية' }}</span>
   <h2>@foreach ($t['lines'] ?? [$t['name']] as $line)<bdi>{{ $line }}</bdi>{{ ' ' }}@endforeach</h2>
   <div class="sc-facts">@foreach ($t['facts'] as $f)<span>{{ $f }}</span>@endforeach</div>
   <p class="sc-lead">{{ $t['pitch'] }}</p>
   <div class="sc-cta"><a class="btn btn-red" href="#apply" data-pick="{{ $key }}">{{ $on ? 'قدّم على منحة '.$t['short'] : 'سجّل اهتمامك' }}</a><a class="btn btn-ghost" href="{{ Scholarships::whatsapp($key) }}" target="_blank" rel="noopener" data-label="منحة: {{ $t['short'] }}"><span data-ic="wa"></span>اسأل عنها</a></div>
  </div>
  @if ($key === 'devops')
  <div class="sc-duo">{{ $pic('devops-lab-2026', 'دفعة منحة DevOps 2026 في المعمل، كل متدرب على جهازه') }}{{ $pic('devops-mentor-2026', 'المنتور بيتابع متدرب في منحة DevOps على جهازه، 2026', '(max-width:760px) 40vw, 260px') }}</div>
  @elseif ($key === 'flutter')
  <div class="sc-app" role="img" aria-label="رسم توضيحي: كود Flutter وجنبه شاشة التطبيق اللي بيطلع منه">
   <pre dir="ltr" aria-hidden="true"><i>class</i> <b>OrdersScreen</b> <i>extends</i> StatelessWidget {
  <i>Widget</i> build(context) {
    <i>return</i> <b>Scaffold</b>(
      appBar: <b>AppBar</b>(
        title: <b>Text</b>(<u>'طلباتي'</u>),
      ),
      body: <b>OrdersList</b>(),
      floatingActionButton:
        <b>NewOrderButton</b>(),
    );
  }
}</pre>
   <div class="ph" aria-hidden="true"><div class="bar"><span>9:41</span></div><div class="ttl">طلباتي</div>
    <ul><li><i></i><span><b>طلب 1042</b><small>في الطريق إليك</small></span></li><li><i></i><span><b>طلب 1041</b><small>بيتجهز دلوقتي</small></span></li><li><i></i><span><b>طلب 1038</b><small>اتسلّم</small></span></li><li><i></i><span><b>طلب 1035</b><small>اتسلّم</small></span></li></ul><span class="fab">+</span></div>
  </div>
  @else
  <div class="sc-duo one">{{ $pic('project-2026', 'متدربة في منحة System Administration بتعرض مشروع التخرج، 2026') }}</div>
  @endif
 </div>
 @if ($t['tools'])
 <div class="sc-tools"><h3>الأدوات اللي هتشتغل بيها</h3>
  <ul style="--n:{{ count($t['tools']) }};--mn:{{ count($t['tools']) % 3 ? 4 : 3 }}">@foreach ($t['tools'] as $logo => $tool)<li><span><img src="{{ $a('logos/'.$logo) }}" alt="" width="64" height="64" loading="lazy"></span><b>{{ $tool }}</b></li>@endforeach</ul></div>
 @endif
 <div class="sc-plan">
  <div><h3>هتتعلم إيه</h3><ol class="sc-weeks">@foreach ($t['weeks'] as [$w, $d])<li><b>{{ $w }}</b><span>{{ $d }}</span></li>@endforeach</ol></div>
  <dl class="sc-dl">
   <div><dt>الوظايف اللي تقدّم عليها بعدها</dt><dd class="en">{{ $t['jobs'] }}</dd></div>
   <div><dt>محتاج تكون عارف إيه</dt><dd>{{ $t['need'] }}</dd></div>
   @if ($t['who'])<div><dt>مع مين</dt><dd>{{ $t['who'] }}</dd></div>@endif
   <div><dt>فين وإمتى</dt><dd>حضور في {{ $t['where'] ?? 'مقر Senior Academy في مدينة نصر' }}، من الأحد للخميس، وبتفرغ كامل.</dd></div>
   @if ($key === 'flutter')<div class="hall">{{ $pic('project-team-2026', 'فريق من دفعة 2026 بيعرض مشروع التخرج في منح EFE-Egypt', '(max-width:760px) 92vw, 420px') }}<small>في آخر المنحة بتعرض مشروع تخرجك مع فريقك. من عرض مشاريع دفعة 2026</small></div>@endif
  </dl>
 </div>
</div></section>
@endforeach
</div>

<section class="band sc-nums"><div class="wrap">
 <ul>
  <li><b>101</b> <span>اتخرجوا من 4 دفعات</span></li>
  <li><b>93%</b> <span>نسبة حضور صيف 2026</span></li>
  <li><b>63</b> <span>بدأوا شغل أو تدريب عملي</span></li>
 </ul>
 <p>الأرقام لدفعات DevOps و System Administration من أكتوبر 2025، ورقم الشغل والتدريب العملي محدّث في ديسمبر 2026.</p>
</div></section>

<section class="band alt" id="story"><div class="wrap">
 <div class="head"><h2>الحكاية من أول يوم لحد الصورة</h2><p class="sc-lead">كل الصور من دفعات منحة EFE-Egypt في 2025 و 2026.</p></div>
 <div class="sc-album">
  <figure class="sc-ph w7">{{ $pic('day-one', 'متدربو منحة EFE-Egypt في أول أسبوع في قاعة Senior Academy، 2026') }}<figcaption><b>أول أسبوع: بداية الدفعة</b><span>خريجين من كليات مختلفة، جمعهم هدف واحد وفريق واحد.</span></figcaption></figure>
  <figure class="sc-ph w5">{{ $pic('class-focus', 'متدربات ومتدربين مركزين في المعمل، 2026') }}<figcaption><b>التطبيق العملي</b><span>كل متدرب على جهازه، بينفّذ بنفسه خطوة بخطوة.</span></figcaption></figure>
  <figure class="sc-ph w4 tall">{{ $pic('mentor', 'المنتور بيساعد متدرب على اللابتوب، 2026') }}<figcaption><b>متابعة عن قرب</b><span>المنتور جنبك في المعمل، يوجّهك لحد ما توصل للحل.</span></figcaption></figure>
  <figure class="sc-ph w8">{{ $pic('class-devops', 'متدربو منحة DevOps في الامتحان العملي، 2026', '(max-width:760px) 92vw, 830px') }}<figcaption><b>يوم الامتحان العملي</b><span>تركيز كامل، وفرصة تثبت فيها إنك تقدر تطبّق اللي اتعلمته.</span></figcaption></figure>
  <figure class="sc-ph w6">{{ $pic('interview', 'جلسة فردية بين المدرب والمتدرب، 2026') }}<figcaption><b>جلسة فردية مع المدرب</b><span>تعرف نقط قوتك، وإيه اللي محتاج تطوّره، وتستعد للإنترفيو.</span></figcaption></figure>
  <figure class="sc-ph w6">{{ $pic('project-2026', 'متدربة بتعرض مشروع التخرج، وجنبها لافتة EFE-Egypt، 2026') }}<figcaption><b>تعرض مشروعك بنفسك</b><span>تشرح اللي بنيته قدام الحضور، وترد على أسئلتهم.</span></figcaption></figure>
  <figure class="sc-ph w12">{{ $pic('cohort-2025', 'دفعة منحة DevOps 2025 بالشهادات في حفل التخرج', '(max-width:760px) 92vw, 1240px') }}<figcaption><b>يوم التخرج</b><span>نهاية رحلة من الالتزام والمجهود، وبداية الطريق المهني. دفعة DevOps، ديسمبر 2025.</span></figcaption></figure>
 </div>
</div></section>

<section class="band" id="cohorts-2026"><div class="wrap">
 <div class="head"><h2>دفعات 2026</h2><p class="sc-lead">متدربين DevOps و System Administration مع EFE-Egypt، في القاعة وفي عرض المشاريع.</p></div>
 <div class="sc-album">
  <figure class="sc-ph w7">{{ $pic('cohort-devops-2026', 'صورة جماعية لدفعة منحة DevOps 2026 في القاعة') }}<figcaption><b>دفعة 2026 · DevOps</b></figcaption></figure>
  <figure class="sc-ph w5">{{ $pic('cohort-sysadmin-2026', 'صورة جماعية لدفعة منحة System Administration 2026') }}<figcaption><b>دفعة 2026 · System Administration</b></figcaption></figure>
  <figure class="sc-ph w5">{{ $pic('team-2026', 'متدربين DevOps بيشتغلوا مع بعض، 2026') }}<figcaption><b>شغل جماعي في المعمل</b></figcaption></figure>
  <figure class="sc-ph w7">{{ $pic('project-team-2026', 'فريق بيعرض مشروع التخرج في منحة System Administration 2026') }}<figcaption><b>فريق بيعرض مشروع التخرج</b></figcaption></figure>
  <figure class="sc-ph w7">{{ $pic('group-devops-2026', 'متدربين DevOps مع م. جمال محمد، 2026') }}<figcaption><b>متدربين DevOps مع م. جمال محمد</b></figcaption></figure>
  <figure class="sc-ph w5">{{ $pic('group-sysadmin-2026', 'متدربين System Administration مع م. عبد الرحمن أحمد، 2026') }}<figcaption><b>متدربين System Administration مع م. عبد الرحمن أحمد</b></figcaption></figure>
 </div>
</div></section>

<section class="band alt" id="videos"><div class="wrap">
 <div class="head"><h2>شوفها وهي بتحصل</h2></div>
 <div class="sc-vids">
  <figure class="sc-vid main"><video controls preload="none" playsinline poster="{{ asset('assets/videos/devops-graduation-day-efe-2025.jpg') }}"><source src="{{ asset('assets/videos/devops-graduation-day-efe-2025.mp4') }}" type="video/mp4"></video><figcaption>يوم مشاريع التخرج، دفعة DevOps 2025</figcaption></figure>
  @foreach ($clips as [$clip, $caption])
  <figure class="sc-vid v"><video muted loop playsinline preload="none" poster="{{ $a($clip.'.webp') }}" data-loop aria-label="{{ $caption }}"><source src="{{ $a($clip.'.mp4') }}" type="video/mp4"></video><figcaption>{{ $caption }}</figcaption></figure>
  @endforeach
 </div>
</div></section>

<section class="band" id="now"><div class="wrap">
 <div class="head"><h2>كانوا في الصورة. ودلوقتي هنا</h2><p class="sc-lead">دوس على أي اسم تشوف اللي منشور على حسابه على LinkedIn.</p></div>
 <div class="sc-ppl">
 @foreach ($stories as [$company, $name, $role, $cohort, $file])
  <button type="button" data-proof="{{ asset('assets/proof/story-'.$file.'.jpg') }}" data-name="{{ $name }}"><span class="co"><bdi>{{ $company }}</bdi></span><span class="nm"><b><bdi>{{ $name }}</bdi></b><span><bdi>{{ $role }}</bdi> · {{ $cohort }}</span></span><span class="go"><i data-ic="li"></i><span>شوف الإثبات</span></span></button>
 @endforeach
 </div>
</div></section>

<section class="band alt" id="fair"><div class="wrap sc-fair">
 <div><h2>المرة دي الشركات هي اللي جت</h2><p class="sc-lead">في ختام دفعة 2025 الخريجين قعدوا مع مسؤولي التوظيف وجهًا لوجه في معرض توظيف. كل واحد بالـ CV بتاعه، ومشروعه، وكلام اتدرب عليه قبلها.</p></div>
 <div class="ph3">{{ $pic('jobfair-1', 'خريجة في مقابلة مع شركة توظيف في معرض التوظيف 2025', '(max-width:1000px) 30vw, 240px') }}{{ $pic('jobfair-2', 'خريج في مقابلة مع شركة تقنية في معرض التوظيف 2025', '(max-width:1000px) 30vw, 240px') }}{{ $pic('jobfair-3', 'خريجة بتتكلم مع مسؤولي توظيف في معرض التوظيف 2025', '(max-width:1000px) 30vw, 240px') }}</div>
</div></section>

<section class="band" id="money"><div class="wrap sc-deal">
 <div>
  <h2>هتدفع إيه بالظبط</h2>
  <p class="sc-lead">كل جنيه مكتوب هنا قبل ما تقدّم.</p>
  <div class="sc-bill"><h3>حساب المنحة</h3><dl>
   <div><dt>تكلفة التدريب</dt><dd class="n">ممولة بالكامل</dd><dd class="d">المحاضرات والمعامل والمشاريع والمهارات الشخصية.</dd></div>
   <div><dt>تأمين جدية</dt><dd class="n">{{ $deposit }} جنيه</dd><dd class="d">بيرجعلك كامل في آخر المنحة، بشرط الالتزام بالحضور والشروط لحد النهاية.</dd></div>
   <div><dt>رسوم إدارية</dt><dd class="n">{{ $fee }} جنيه</dd><dd class="d">بتتدفع مرة واحدة ومش بترجع.</dd></div>
   <div class="sum"><dt>اللي عليك فعليًا لو التزمت</dt><dd class="n">{{ $fee }} جنيه</dd></div>
  </dl></div>
 </div>
 <div>
  <h2>المنحة دي ليك؟</h2>
  <p class="sc-lead">علّم على اللي ينطبق عليك.</p>
  <ul class="sc-q" id="sc-q">
  @foreach ($checks as [$q, $small])
   <li><label><input type="checkbox"><span>{{ $q }}@if ($small)<small>{{ $small }}</small>@endif</span></label></li>
  @endforeach
  </ul>
  <div class="sc-res" id="sc-res" aria-live="polite"></div>
 </div>
</div></section>

<section class="band alt" id="steps"><div class="wrap">
 <div class="head"><h2>من الفورم لحد أول يوم</h2></div>
 <ol class="sc-steps">
  <li><b>تملا الفورم</b><p>حوالي 5 دقايق من الموبايل. جهّز صورة البطاقة والـ CV. مفيش دفع هنا.</p></li>
  <li><b>نراجع طلبك</b><p>لو مناسب للشروط بنكلمك على الموبايل أو واتساب.</p></li>
  <li><b>اختبار ومقابلات</b><p>اختبار تقني حوالي نص ساعة، ومقابلة تقنية، ومقابلة إنجليزي.</p></li>
  <li><b>تتقبل وتجهز ورقك</b><p>شهادة التخرج، البطاقة، صورة شخصية، وموقف التجنيد للشباب.</p></li>
 </ol>
</div></section>

<section class="band" id="apply"><div class="wrap">
 <div class="head"><h2>قدّم على مكانك في الصورة</h2><p class="sc-lead">طلبك بيوصل لفريق المنح عندنا على طول. مش هنطلب منك أي فلوس في الفورم.</p></div>
 <div class="sc-apply">
  <div class="sc-side">
   <aside class="sc-me" id="sc-me" aria-hidden="true">
    <div class="win"><img src="{{ $a('cohort-2025-sm.webp') }}" alt="" loading="lazy"><div class="who" id="sc-who">؟</div></div>
    <div class="nm" id="sc-nm">اسمك هنا</div><div class="tk" id="sc-tk"></div><span class="stamp">طلبك وصل</span>
   </aside>
   <div class="sc-ready"><h3>جهّز دول قبل ما تبدأ</h3><ul><li>صورة البطاقة، وش وضهر في صورة واحدة</li><li>الـ CV بصيغة PDF أو Word</li><li>لينك LinkedIn ولينك GitHub</li></ul></div>
  </div>
  <div class="panel">
   @if (filled(setting('scholarships.notice')))<p class="sc-note">{{ setting('scholarships.notice') }}</p>@endif
   <form class="form" id="sc-f" novalidate>
    <ol class="sc-prog" id="sc-prog">@foreach ($steps as $step)<li><button type="button"><i>{{ $loop->iteration }}</i><span>{{ $step }}</span></button></li>@endforeach</ol>

    <section class="sc-step" data-step aria-label="{{ $steps[0] }}">
     <fieldset class="field"><legend>عايز تقدّم على إيه؟ <i>*</i><small>لو اخترت المنحتين، الاختيار الأساسي هو الأولوية عندك</small></legend><div class="sc-pick">
      @php($choices = Scholarships::choices())
      @foreach ($choices as $value => $c)
      <label><input type="radio" name="track" value="{{ $value }}" data-name="{{ $c['label'] }}" data-open="{{ Scholarships::isOpen($c['tracks'][0]) ? 1 : 0 }}" required @checked($value === array_key_first($choices))><span>{{ $c['label'] }}</span><small>{{ $c['note'] }}</small></label>
      @endforeach
     </div></fieldset>
     <div class="field"><label for="sc-n">الاسم بالكامل <i>*</i></label><input id="sc-n" name="name" required maxlength="120" autocomplete="name"></div>
     <div class="row2">{{ $pills('gender', 'النوع') }}
      <div class="field"><label for="sc-b">تاريخ الميلاد <i>*</i></label><input id="sc-b" name="birth_date" type="date" required min="{{ now()->subYears(60)->addDay()->toDateString() }}" max="{{ now()->subYears(16)->subDay()->toDateString() }}" autocomplete="bday"></div></div>
    </section>

    <section class="sc-step" data-step aria-label="{{ $steps[1] }}" hidden>
     <div class="row2"><div class="field"><label for="sc-p">الموبايل (عليه واتساب) <i>*</i></label><input id="sc-p" name="phone" type="tel" dir="ltr" required maxlength="40" pattern="[0-9+\(\)\s\-]{7,}" title="اكتب رقم موبايل صحيح" autocomplete="tel" placeholder="01xxxxxxxxx"></div>
      <div class="field"><label for="sc-p2">رقم تاني للتواصل</label><input id="sc-p2" name="phone2" type="tel" dir="ltr" maxlength="40" pattern="[0-9+\(\)\s\-]{7,}" title="اكتب رقم موبايل صحيح" placeholder="اختياري"></div></div>
     <div class="field"><label for="sc-e">البريد الإلكتروني <i>*</i></label><input id="sc-e" name="email" type="email" dir="ltr" required maxlength="190" autocomplete="email"></div>
     <div class="field"><label for="sc-ad">العنوان الحالي <i>*</i></label><textarea id="sc-ad" name="address" class="sm" required maxlength="300" autocomplete="street-address" placeholder="المحافظة، المنطقة، الشارع"></textarea></div>
     {{ $pills('housing', 'لو عنوانك خارج القاهرة الكبرى، هتقدر يكون ليك سكن في القاهرة فترة المنحة؟', 'القاهرة الكبرى: القاهرة، الجيزة، أكتوبر، حلوان، شبرا الخيمة، القليوبية. لو ساكن فيها اختار نعم') }}
    </section>

    <section class="sc-step" data-step aria-label="{{ $steps[2] }}" hidden>
     {{ $pills('study_status', 'الوضع الدراسي الحالي') }}
     <div class="row2"><div class="field"><label for="sc-fc">الدراسة (كلية، تخصص، جامعة) <i>*</i></label><input id="sc-fc" name="faculty" required maxlength="200" placeholder="مثلًا: حاسبات، علوم حاسب، جامعة القاهرة"></div>
      <div class="field"><label for="sc-g">سنة التخرج <i>*</i></label><select id="sc-g" name="grad_year" required><option value="">اختار</option>@foreach (range(now()->year + 5, now()->year - 15) as $y)<option>{{ $y }}</option>@endforeach</select></div></div>
     {{ $pills('certificate', 'متوفر معاك شهادة الجامعة أو بيان النجاح لآخر سنة دراسية؟') }}
     {{ $pills('job_status', 'الوضع الوظيفي الحالي') }}
     <div class="sc-men" id="sc-men">{{ $pills('military', 'موقفك من التجنيد') }}{{ $pills('military_doc', 'متوفر معاك شهادة التجنيد؟') }}</div>
    </section>

    <section class="sc-step" data-step aria-label="{{ $steps[3] }}" hidden>
     <div class="field"><label for="sc-w">قدّم نفسك بشكل مبسط، وليه ممكن نختارك لدخول المنحة؟</label><textarea id="sc-w" name="why" maxlength="1500" placeholder="اختياري، بس جملتين منك بيفرقوا معانا"></textarea></div>
     <div class="row2"><div class="field"><label for="sc-li">حساب LinkedIn <i>*</i></label><input id="sc-li" name="linkedin" dir="ltr" required maxlength="255" inputmode="url" autocapitalize="none" placeholder="linkedin.com/in/..."></div>
      <div class="field"><label for="sc-gh">حساب GitHub <i>*</i></label><input id="sc-gh" name="github" dir="ltr" required maxlength="255" inputmode="url" autocapitalize="none" placeholder="github.com/..."></div></div>
     <p class="formnote">لو معندكش حساب فيهم، اكتب: لا يوجد.</p>
     {{ $upload('id_card', 'صورة البطاقة الشخصية', 'الوش والضهر في صورة واحدة. JPG أو PNG أو PDF، لحد 10 ميجا', '.jpg,.jpeg,.png,.webp,.pdf', 10) }}
     {{ $upload('cv', 'السيرة الذاتية (CV)', 'PDF أو Word، لحد 5 ميجا', '.pdf,.doc,.docx', 5) }}
     <p class="formnote sc-agree">بإرسال الطلب إنت موافق على مشاركة بياناتك مع Senior Academy و <bdi>EFE-Egypt</bdi>.</p>
    </section>

    <div class="sc-nav"><button class="btn btn-ghost" type="button" id="sc-back" hidden>رجوع</button><button class="btn btn-red" type="button" id="sc-next">التالي</button><button class="btn btn-red" type="submit" id="sc-send" hidden>ابعت طلبي</button></div>
   </form>
  </div>
 </div>
</div></section>

<section class="band alt" id="faq"><div class="wrap">
 <div class="head"><h2>أسئلة بتتسأل كل يوم</h2></div>
 @foreach (Scholarships::faqGroups() as [$group, $items])
 <h3 class="sc-faq-h">{{ $group }}</h3>
 <div class="sc-faq">@foreach ($items as [$q, $answer])<details><summary><span>{{ Scholarships::faqHtml($q) }}</span></summary><p>{{ Scholarships::faqHtml($answer) }}</p></details>@endforeach</div>
 @endforeach
 <div class="sc-cta" style="margin-top:32px"><a class="btn wa-btn" href="{{ $wa }}" target="_blank" rel="noopener" data-label="منح: الأسئلة"><span data-ic="wa"></span>سؤالك مش هنا؟ ابعته واتساب</a></div>
</div></section>

<div class="sc-bar" id="sc-bar"><a class="btn btn-red" href="#apply">قدّم على المنحة</a><a class="btn wa-btn" href="{{ $wa }}" target="_blank" rel="noopener" aria-label="واتساب المنح" data-label="منح: الشريط الثابت"><span data-ic="wa"></span></a></div>
</main>
@endsection

@push('scripts')
@verbatim
<script>
{
const { ic, esc, modal, sendForm, track } = UI;
const $ = s => document.querySelector(s), $$ = s => [...document.querySelectorAll(s)];
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
$$('.sc [data-ic]').forEach(e => { e.outerHTML = ic(e.dataset.ic); });

/* the floating button opens the scholarships' WhatsApp here, not the academy's */
const waUrl = $('#sc-bar .wa-btn').href, float = $('.wa-float');
if (float) { float.href = waUrl; float.dataset.label = 'منح: الزرار العائم'; }

/* the empty place takes the visitor's name and track while they type */
const f = $('#sc-f'), me = $('#sc-me');
const picked = () => f.querySelector('[name=track]:checked');
const draw = () => {
  const name = $('#sc-n').value.trim();
  me.classList.toggle('named', !!name);
  $('#sc-who').textContent = name ? [...name][0] : '؟';
  $('#sc-nm').textContent = name || 'اسمك هنا';
  $('#sc-tk').textContent = picked() ? picked().dataset.name : '';
};
f.addEventListener('input', draw); f.addEventListener('change', draw); draw();
$$('[data-pick]').forEach(a => a.addEventListener('click', () => {
  const r = f.isConnected && f.querySelector(`[value="${a.dataset.pick}"]`);
  if (r) { r.checked = true; draw(); }
}));

/* the form in steps: the visitor moves between them freely, and the required answers are asked for only on sending.
   The submit listener comes before sendForm's, so Enter in an early step goes on instead of sending. The form is novalidate,
   because the browser would silently stop at a missing answer in a hidden step. */
const steps = $$('#sc-f [data-step]'), tabs = $$('#sc-prog button'), last = steps.length - 1;
let at = 0;
const bad = i => [...steps[i].querySelectorAll('input,select,textarea')].find(e => !e.checkValidity());
const go = (i, focus = true) => {
  at = i;
  steps.forEach((s, n) => { s.hidden = n !== i; });
  tabs.forEach((b, n) => { b.classList.toggle('ok', n !== i && !bad(n)); b.toggleAttribute('aria-current', n === i); });
  $('#sc-back').hidden = i === 0; $('#sc-next').hidden = i === last; $('#sc-send').hidden = i !== last;
  if (focus && f.getBoundingClientRect().top < 70) f.parentNode.scrollIntoView({ behavior: calm ? 'auto' : 'smooth' });
};
$('#sc-next').addEventListener('click', () => go(at + 1));
$('#sc-back').addEventListener('click', () => go(at - 1));
tabs.forEach((b, n) => b.addEventListener('click', () => go(n, false)));
f.addEventListener('submit', e => {
  const miss = at === last ? steps.findIndex((s, n) => bad(n)) : at + 1;
  if (miss < 0) return;
  e.preventDefault(); e.stopImmediatePropagation();
  const asked = at === last;
  if (miss !== at) go(miss, !asked);
  /* the first missing answer, in its own step */
  if (asked) { bad(miss).reportValidity(); UI.toast('لسه فيه بيانات إجبارية ناقصة، كمّلها وابعت تاني'); }
});
f.addEventListener('refused', e => {
  const i = steps.findIndex(s => e.detail.some(k => s.querySelector(`[name="${k}"]`)));
  if (i >= 0) go(i);
});

/* the army questions are for men only */
const men = $('#sc-men');
const army = () => {
  const off = f.querySelector('[name=gender]:checked')?.value !== 'ذكر';
  men.hidden = off; men.querySelectorAll('input').forEach(i => { i.disabled = off; });
};
f.querySelectorAll('[name=gender]').forEach(r => r.addEventListener('change', army)); army();

/* a photo over 1 MB is made smaller here, so it goes up fast on a phone's connection: about 4 megapixels, where the ID's
   text is still easy to read. The photo's own data (place, device) goes away with it. A PDF, or a photo the browser can't
   open, stays as it is. */
const smaller = async file => {
  if (!/^image\/(jpeg|png|webp)$/.test(file.type) || file.size < 1048576) return file;
  const img = new Image(), url = URL.createObjectURL(file);
  try {
    /* onload, not decode(): decode() waits for as long as the page is hidden */
    await new Promise((ok, no) => { img.onload = ok; img.onerror = no; img.src = url; });
    const k = Math.min(1, Math.sqrt(4e6 / (img.naturalWidth * img.naturalHeight)));
    const c = document.createElement('canvas');
    c.width = Math.round(img.naturalWidth * k); c.height = Math.round(img.naturalHeight * k);
    const x = c.getContext('2d');
    x.fillStyle = '#fff'; x.fillRect(0, 0, c.width, c.height);
    x.imageSmoothingQuality = 'high'; x.drawImage(img, 0, 0, c.width, c.height);
    const out = await new Promise(r => c.toBlob(r, 'image/jpeg', .85));
    return out && out.size < file.size ? new File([out], file.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }) : file;
  } catch { return file; } finally { URL.revokeObjectURL(url); }
};

/* a file that is still too big is refused here, before the upload */
f.querySelectorAll('[type=file]').forEach(i => i.addEventListener('change', async () => {
  const file = i.files[0], over = x => x && x.size > i.dataset.mb * 1048576;
  i.setCustomValidity(over(file) ? 'ثانية واحدة، بنجهّز الملف' : '');
  i.closest('.drop').classList.toggle('has', !!file && !over(file));
  if (!file) return;
  const small = await smaller(file);
  if (i.files[0] !== file) return; /* another file was chosen meanwhile */
  let sent = file;
  if (small !== file) try { const d = new DataTransfer(); d.items.add(small); i.files = d.files; sent = small; } catch { /* an old browser: the photo goes as it is */ }
  const big = over(sent);
  i.setCustomValidity(big ? `الملف أكبر من ${i.dataset.mb} ميجا، اختار ملف أصغر` : '');
  i.closest('.drop').classList.toggle('has', !big);
  if (big) i.reportValidity();
}));
go(0, false);

sendForm(f, 'scholarship', d => {
  const t = picked(), name = d.name.trim();
  track('scholarship_submit', { label: t.dataset.name });
  me.classList.add('sent');
  const text = `السلام عليكم، أنا ${name}. قدّمت من الموقع على منحة EFE-Egypt (${t.dataset.name}). ممكن تأكيد إن الطلب وصل؟`;
  f.parentNode.innerHTML = `<div class="done"><span class="ok">${ic('check')}</span><h3>طلبك وصل يا ${esc(name.split(/\s+/)[0])}</h3>
   <p>${t.dataset.open === '1' ? 'هنراجعه، ولو مناسب للشروط هنكلمك على الموبايل أو واتساب.' : 'هنكلمك أول ما التقديم على الدفعة الجاية يفتح.'} خلي موبايلك قريب.</p>
   <a class="btn wa-btn" href="${esc(waUrl.split('?')[0])}?text=${encodeURIComponent(text)}" target="_blank" rel="noopener" data-label="منح: بعد التقديم">${ic('wa')}أكّد طلبك على واتساب</a></div>`;
  $('#apply').scrollIntoView({ behavior: calm ? 'auto' : 'smooth' });
});

/* "is it for you": the answers stay on the page, they are not sent */
const boxes = $$('#sc-q input'), res = $('#sc-res');
const count = () => {
  const n = boxes.filter(b => b.checked).length, all = boxes.length;
  res.innerHTML = n === all ? '<span>كل الشروط عندك. المكان ده شبهك.</span><a class="btn btn-red" href="#apply">قدّم دلوقتي</a>'
    : `<span>${n === all - 1 ? 'ناقصك واحدة بس. مش متأكد منها؟ اسألنا على واتساب.' : n ? `${n} من ${all}` : 'علّم على الستة علشان تعرف.'}</span>`;
};
boxes.forEach(b => b.addEventListener('change', count)); count();

$$('[data-proof]').forEach(b => b.addEventListener('click', () => modal(`<div class="sc-proof"><h3><bdi>${esc(b.dataset.name)}</bdi></h3><img src="${esc(b.dataset.proof)}" alt="من حساب ${esc(b.dataset.name)} على LinkedIn"><p>لقطة من حسابه على LinkedIn.</p></div>`)));

/* the silent clips play only while they are on screen; a tap pauses them */
const clips = $$('video[data-loop]');
if (calm || !('IntersectionObserver' in window)) clips.forEach(v => { v.controls = true; });
else {
  const io = new IntersectionObserver(es => es.forEach(({ target: v, isIntersecting: seen }) => { if (seen && !v.dataset.off) v.play().catch(() => {}); else v.pause(); }), { threshold: .4 });
  clips.forEach(v => {
    io.observe(v);
    v.addEventListener('click', () => { if (v.paused) { delete v.dataset.off; v.play(); } else { v.dataset.off = 1; v.pause(); } });
  });
}

/* the phone's bar: after the hero, and away while the form is on screen */
const bar = $('#sc-bar'), hero = $('.sc-hero .sc-cta'), apply = $('#apply');
const place = () => {
  const a = apply.getBoundingClientRect();
  bar.classList.toggle('on', hero.getBoundingClientRect().bottom < 0 && (a.top > innerHeight * .7 || a.bottom < 80));
};
addEventListener('scroll', place, { passive: true }); addEventListener('resize', place); place();
}
</script>
@endverbatim
@endpush
