{{--
    A course page's content in plain markup, for crawlers that do not run scripts. detail() in courses.blade.php draws the full page
    over it for visitors, from the same data: anything added here must also be shown there.
    $c: the course in window.SD's shape · $text: App\Support\CourseText · $reviews: its testimonials
--}}
@php
    use App\Support\CourseText;
    $p = $c['page'] ?? [];
    $lists = array_filter([
        'هتطلع قادر تعمل على إيه؟' => $p['outcomes'] ?? [],
        'نتايج الكورس' => $c['outcomes'] ?? [],
        'المتطلبات المسبقة' => $c['prereq'] ?? [],
        'مين يحضر' => $c['audience'] ?? [],
        'الوظايف اللي الكورس بيأهلك ليها' => ($p['positions'] ?? []) ?: ($c['positions'] ?? []),
    ]);
    $cohorts = $text->cohorts();
@endphp
<section class="band"><div class="wrap">
 <h2 class="blockt">معلومات الكورس</h2>
 <ul>@foreach ($text->facts() as $label => $value)<li><b>{{ $label }}:</b> {{ $value }}</li>@endforeach</ul>

 <h2 class="blockt">مواعيد الدفعات</h2>
 @if ($cohorts)
 <ul>@foreach ($cohorts as $co)<li>Cycle {{ $co['cyc'] ?? '' }}: {{ $co['live'] ? 'بدأت والاشتراك متاح' : 'متاح للحجز' }}@isset($co['d']) · {{ CourseText::date($co['d']) }}@endisset · {{ implode(' · ', array_filter([$co['day'] ?? null, $co['time'] ?? null, $co['mode'] ?? null, $co['by'] ?? null])) }}</li>@endforeach</ul>
 @elseif ($soon = $text->soon())
 <p>جاري تجهيز مواعيد Cycle {{ $soon['cyc'] ?? '' }}.</p>
 @else
 <p>اسأل عن أقرب ميعاد، ونبلغك أول ما الحجز يفتح.</p>
 @endif

 @foreach ($lists as $title => $items)
 <h2 class="blockt">{{ $title }}</h2>
 <ul>@foreach ($items as $item)<li>{{ $item }}</li>@endforeach</ul>
 @endforeach
 @if (filled($p['salary'] ?? ''))<p>رينج المرتبات: {{ $p['salary'] }}</p>@endif

 <h2 class="blockt">المنهج</h2>
 <ol dir="ltr">
 @if (! empty($c['stages']))
 @foreach ($c['stages'] as $s)
  <li><h3>{{ $s['t'] }}</h3>
   @if (! empty($s['w']))<p>{{ $s['w'] }}</p>@endif
   @if (! empty($s['lec']) || ! empty($s['hands']))<ul>@foreach ([...($s['lec'] ?? []), ...($s['hands'] ?? [])] as $line)<li>{{ $line }}</li>@endforeach</ul>@endif
   @if (! empty($s['lab']))<p>Lab: {{ $s['lab'] }}</p>@endif
   @if (! empty($s['cs']))<p>Case Study: {{ $s['cs'] }}</p>@endif
  </li>
 @endforeach
 @else
 @foreach ($c['modules'] as $m)<li><h3>{{ $m[0] }}</h3><p>{{ $m[1] ?? '' }}</p>@if (! empty($m[2]))<p>Lab: {{ $m[2] }}</p>@endif</li>@endforeach
 @endif
 </ol>
 @if (! empty($c['tools']))<h2 class="blockt">الأدوات اللي هتشتغل عليها</h2><p dir="ltr">{{ implode(', ', $c['tools']) }}</p>@endif

 @if (! empty($c['projects']))
 <h2 class="blockt">المشاريع</h2>
 <ul>@foreach ($c['projects'] as $pr)<li><h3 dir="ltr">{{ $pr['t'] }}</h3><p>{{ $pr['d'] }}</p></li>@endforeach</ul>
 @endif

 @if (! empty($p['faq']))
 <h2 class="blockt">أسئلة بتتسأل كتير</h2>
 @foreach ($p['faq'] as [$q, $a])<h3>{{ $q }}</h3><p>{{ $a }}</p>@endforeach
 @endif

 @if ($reviews)
 <h2 class="blockt">آراء الطلاب</h2>
 @foreach ($reviews as $r)<blockquote><p>{{ $r['text'] }}</p><cite>{{ implode(' · ', array_filter([$r['name'], $r['role']])) }}</cite></blockquote>@endforeach
 @endif

 @if (filled($c['req'] ?? ''))<h2 class="blockt">متطلبات الالتحاق</h2><p>{{ $c['req'] }}</p>@endif

 <h2 class="blockt">احجز مكانك</h2>
 <p><a href="tel:{{ $contact['mobileIntl'] }}" dir="ltr">{{ $contact['mobile'] }}</a> · <a href="{{ $contact['wa'] }}">واتساب</a> · {{ $contact['branch'] }}: {{ $contact['address'] }}</p>
 @if (filled($p['pdf'] ?? ''))<p><a href="{{ $p['pdf'] }}">المنهج كامل PDF</a></p>@endif
</div></section>
