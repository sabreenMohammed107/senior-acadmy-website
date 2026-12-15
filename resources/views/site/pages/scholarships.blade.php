{{-- The scholarships with EFE-Egypt. The thread of the page: the graduation photo has an empty place, and the form fills it with the visitor's name.
     Tracks, questions and settings come from App\Support\Scholarships; every photo is from the 2025 and 2026 cohorts. --}}
@extends('site.layout')

@php
    use App\Http\Controllers\Site\FormController;
    use App\Support\Scholarships;

    $tracks = Scholarships::listed();
    $open = array_values(array_filter(array_keys($tracks), fn ($k) => Scholarships::isOpen($k)));
    $first = array_key_first($tracks);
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
    $select = fn (string $name, string $label) => new \Illuminate\Support\HtmlString(
        "<div class=\"field\"><label for=\"sc-{$name}\">".e($label)." <i>*</i></label><select id=\"sc-{$name}\" name=\"{$name}\" required><option value=\"\">اختار</option>"
        .collect($options[$name])->map(fn ($o) => '<option>'.e($o).'</option>')->join('').'</select></div>'
    );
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
        ['ساكن في القاهرة أو الجيزة', null],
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
  <div><h3>هتتعلم إيه بالترتيب</h3><ol class="sc-weeks">@foreach ($t['weeks'] as [$w, $d])<li><b>{{ $w }}</b><span>{{ $d }}</span></li>@endforeach</ol></div>
  <dl class="sc-dl">
   <div><dt>الوظايف اللي تقدّم عليها بعدها</dt><dd class="en">{{ $t['jobs'] }}</dd></div>
   <div><dt>محتاج تكون عارف إيه</dt><dd>{{ $t['need'] }}</dd></div>
   @if ($t['who'])<div><dt>مع مين</dt><dd>{{ $t['who'] }}</dd></div>@endif
   <div><dt>فين وإمتى</dt><dd>حضور في القاعة في مدينة نصر، من الأحد للخميس، وبتفرغ كامل.</dd></div>
   @if ($key === 'flutter')<div class="hall">{{ $pic('hall-2026', 'متدربين في قاعة Senior Academy في مدينة نصر، 2026', '(max-width:760px) 92vw, 420px') }}<small>القاعة في مدينة نصر، من دفعة 2026</small></div>@endif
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
  <li><b>تملا الفورم</b><p>حوالي 3 دقايق من الموبايل. مفيش دفع هنا.</p></li>
  <li><b>نراجع طلبك</b><p>لو مناسب للشروط بنكلمك على الموبايل أو واتساب.</p></li>
  <li><b>اختبار ومقابلات</b><p>اختبار تقني حوالي نص ساعة، ومقابلة تقنية، ومقابلة إنجليزي.</p></li>
  <li><b>تتقبل وتجهز ورقك</b><p>شهادة التخرج، البطاقة، صورة شخصية، وموقف التجنيد للشباب.</p></li>
 </ol>
</div></section>

<section class="band" id="apply"><div class="wrap">
 <div class="head"><h2>قدّم على مكانك في الصورة</h2><p class="sc-lead">طلبك بيوصل لفريق المنح عندنا على طول. مش هنطلب منك أي فلوس في الفورم.</p></div>
 <div class="sc-apply">
  <aside class="sc-me" id="sc-me" aria-hidden="true">
   <div class="win"><img src="{{ $a('cohort-2025-sm.webp') }}" alt="" loading="lazy"><div class="who" id="sc-who">؟</div></div>
   <div class="nm" id="sc-nm">اسمك هنا</div><div class="tk" id="sc-tk"></div><span class="stamp">طلبك وصل</span>
  </aside>
  <div class="panel">
   @if (filled(setting('scholarships.notice')))<p class="sc-note">{{ setting('scholarships.notice') }}</p>@endif
   <form class="form" id="sc-f">
    <fieldset class="field"><legend>المنحة</legend><div class="sc-pick">
     @foreach ($tracks as $key => $t)
     <label><input type="radio" name="track" value="{{ $key }}" data-name="{{ $t['name'] }}" data-open="{{ in_array($key, $open, true) ? 1 : 0 }}" required @checked($key === $first)><span>{{ $t['name'] }}</span><small>{{ in_array($key, $open, true) ? 'مفتوحة' : 'الدفعة الجاية' }}</small></label>
     @endforeach
    </div></fieldset>
    <div class="row2"><div class="field"><label for="sc-n">الاسم بالكامل <i>*</i></label><input id="sc-n" name="name" required maxlength="120" autocomplete="name"></div>
     <div class="field"><label for="sc-p">الموبايل (عليه واتساب) <i>*</i></label><input id="sc-p" name="phone" type="tel" dir="ltr" required autocomplete="tel" placeholder="01xxxxxxxxx"></div></div>
    <div class="row2"><div class="field"><label for="sc-e">الإيميل <i>*</i></label><input id="sc-e" name="email" type="email" dir="ltr" required autocomplete="email"></div>
     <div class="field"><label for="sc-a">السن <i>*</i></label><input id="sc-a" name="age" type="number" inputmode="numeric" min="16" max="60" required></div></div>
    <div class="row2"><div class="field"><label for="sc-fc">الكلية والتخصص <i>*</i></label><input id="sc-fc" name="faculty" required maxlength="160" placeholder="مثلًا: حاسبات، علوم حاسب"></div>
     <div class="field"><label for="sc-g">سنة التخرج <i>*</i></label><select id="sc-g" name="grad_year" required><option value="">اختار</option>@foreach (range(now()->year + 1, now()->year - 12) as $y)<option>{{ $y }}</option>@endforeach</select></div></div>
    <div class="field"><label for="sc-jb">الوظيفة الحالية <i>*</i></label><input id="sc-jb" name="current_job" required maxlength="160" placeholder="اكتب لا أعمل في حالة عدم وجود وظيفة"></div>
    <div class="row2">{{ $select('city', 'ساكن فين') }}{{ $select('military', 'الموقف من التجنيد') }}</div>
    <div class="row2">{{ $select('full_time', 'متفرغ 5 أيام في الأسبوع؟') }}{{ $select('laptop', 'عندك لابتوب شخصي مناسب؟') }}</div>
    <div class="row2">{{ $select('level', 'مستواك دلوقتي في المجال') }}
     <div class="field"><label for="sc-l">LinkedIn أو GitHub</label><input id="sc-l" name="link" type="url" dir="ltr" placeholder="https://"></div></div>
    <div class="field"><label for="sc-w">ليه المنحة دي؟</label><textarea id="sc-w" name="why" maxlength="1500" placeholder="جملتين منك بيفرقوا معانا"></textarea></div>
    <label class="sc-ok"><input type="checkbox" name="consent" value="1" required><span>قريت الشروط والرسوم، وموافق إن Senior Academy و EFE-Egypt يستخدموا بياناتي لمراجعة الطلب والتواصل معايا.</span></label>
    <button class="btn btn-red" type="submit">ابعت طلبي</button>
    <p class="formnote">بياناتك بتتستخدم للمنحة بس. <a href="/privacy-policy">سياسة الخصوصية</a></p>
   </form>
  </div>
 </div>
</div></section>

<section class="band alt" id="faq"><div class="wrap">
 <div class="head"><h2>أسئلة بتتسأل كل يوم</h2></div>
 <div class="sc-faq">@foreach (Scholarships::faq() as [$q, $answer])<details><summary>{{ $q }}</summary><p>{{ $answer }}</p></details>@endforeach</div>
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

sendForm(f, 'scholarship', d => {
  const t = picked(), name = d.name.trim();
  track('scholarship_submit', { label: t.dataset.name });
  me.classList.add('sent');
  const text = `السلام عليكم، أنا ${name}. قدّمت من الموقع على منحة ${t.dataset.name} مع EFE-Egypt. ممكن تأكيد إن الطلب وصل؟`;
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
