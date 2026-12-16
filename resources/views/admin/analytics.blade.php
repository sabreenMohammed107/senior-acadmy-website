@extends('admin.layout')

@php
    use App\Support\GoogleAnalytics as GA;

    $fmt = fn ($n) => number_format((float) $n);
    $duration = fn ($s) => sprintf('%d:%02d', intdiv((int) round($s), 60), (int) round($s) % 60);
@endphp

@section('title', 'إحصائيات الموقع')
@section('heading', 'إحصائيات الموقع')

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            @foreach ($periods as $p)
                <a href="{{ route('admin.analytics.index', ['days' => $p]) }}"
                   @class(['rounded-full border px-3 py-1 text-xs font-semibold', 'border-brand-600 bg-brand-600 text-white' => $p === $days, 'border-zinc-200 text-zinc-700 hover:border-brand-600 hover:text-brand-600' => $p !== $days])>
                    {{ GA::periodLabel($p) }}
                </a>
            @endforeach
        </div>
        @if (empty($report['error']))
            <form method="post" action="{{ route('admin.analytics.refresh') }}" class="flex items-center gap-3 text-xs text-zinc-500">
                @csrf
                <span>{{ $days === 1 ? 'النهارده '.$report['to'].' (مقارنة بامبارح كله)' : 'من '.$report['from'].' لـ '.$report['to'] }} · آخر تحديث {{ \Illuminate\Support\Carbon::parse($report['fetched_at'])->locale('ar')->diffForHumans() }}</span>
                <button class="font-semibold text-brand-600 hover:underline">تحديث الآن</button>
            </form>
        @endif
    </div>

    @if (! empty($report['error']))
        <section class="card p-6 text-sm leading-7 text-zinc-700">
            @if ($report['error'] === 'not_configured')
                <h2 class="mb-2 font-bold">الإحصائيات مش متوصلة لسه</h2>
                <p>محتاجين حاجتين: رقم الـ Property في <a class="font-semibold text-brand-600 hover:underline" href="{{ route('admin.settings.edit', 'seo') }}">الإعدادات ← التتبع</a>{{ $propertyId ? ' (موجود: '.$propertyId.')' : '' }}، وملف مفتاح الـ Service Account على السيرفر في <code class="font-mono text-xs">storage/app/private/ga4-credentials.json</code>.</p>
            @else
                <h2 class="mb-2 font-bold">جوجل ما ردّش بالأرقام</h2>
                <p class="font-mono text-xs break-all text-zinc-500">{{ $report['error'] }}</p>
            @endif
        </section>
    @else
        @php
            $t = $report['totals'];
            $kpis = [
                ['label' => 'الزوار', 'key' => 'activeUsers'],
                ['label' => 'زوار جداد', 'key' => 'newUsers'],
                ['label' => 'الزيارات', 'key' => 'sessions'],
                ['label' => 'مشاهدات الصفحات', 'key' => 'screenPageViews'],
                ['label' => 'التحويلات (Key events)', 'key' => 'keyEvents'],
                ['label' => 'نسبة التفاعل', 'key' => 'engagementRate', 'pct' => true],
                ['label' => 'متوسط مدة الزيارة', 'key' => 'averageSessionDuration', 'time' => true],
            ];
        @endphp

        <div class="mb-6 grid grid-cols-[repeat(auto-fill,minmax(10rem,1fr))] gap-3">
            @foreach ($kpis as $k)
                @php
                    $now = $t['now'][$k['key']] ?? 0;
                    $before = $t['before'][$k['key']] ?? 0;
                    $change = GA::change($now, $before);
                @endphp
                <div class="card p-4">
                    <div class="truncate text-xs text-zinc-500">{{ $k['label'] }}</div>
                    <div class="mt-1 text-2xl leading-tight font-extrabold" dir="ltr">
                        {{ ! empty($k['pct']) ? round($now * 100).'%' : (! empty($k['time']) ? $duration($now) : $fmt($now)) }}
                    </div>
                    @if (! is_null($change))
                        <div @class(['mt-1 text-xs font-bold', 'text-emerald-600' => $change >= 0, 'text-red-600' => $change < 0]) dir="ltr">
                            {{ $change >= 0 ? '▲' : '▼' }} {{ abs($change) }}%
                        </div>
                    @else
                        <div class="mt-1 text-xs text-zinc-400">مفيش مقارنة</div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- visitors per hour (today) or per day: every bar carries its number and its hour / date --}}
        @php
            $daily = $report['daily'];
            $hourly = ! empty($report['hourly']);
            $max = max([1, ...array_column($daily, 'users')]);
            $n = count($daily);
            $every = (int) max(1, ceil($n / 15)); // a date under every bar up to ~15 bars, then every 2nd, 3rd…
            $peak = $daily ? array_search($max, array_column($daily, 'users'), true) : false;
            foreach ($daily as $i => &$d) {
                if ($hourly) {
                    $h = $d['hour'] ?? (int) $d['date'];
                    $d['label'] = (string) ($h % 12 ?: 12);
                    $d['sub'] = $h < 12 ? 'ص' : 'م';
                    $d['title'] = 'من '.GA::hourLabel($h).' لـ '.GA::hourLabel(($h + 1) % 24);
                } else {
                    $date = \Illuminate\Support\Carbon::parse($d['date'])->locale('ar');
                    $d['label'] = $date->format('j/n');
                    $d['sub'] = $n <= 7 ? $date->dayName : '';
                    $d['title'] = $date->dayName.' '.$date->format('j/n');
                }
                $d['show'] = $hourly || $i % $every === 0 || $i === $n - 1;
            }
            unset($d);
        @endphp
        <section class="card mb-6 p-5">
            <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="font-bold">{{ $hourly ? 'الزوار ساعة بساعة (النهارده)' : 'الزوار يوم بيوم' }}</h2>
                @if ($peak !== false && $max > 0)
                    <span class="text-xs text-zinc-500">{{ $hourly ? 'أعلى ساعة' : 'أعلى يوم' }}: <b class="text-zinc-800">{{ $daily[$peak]['title'] }}</b> · {{ $fmt($max) }} زائر</span>
                @endif
            </div>
            @if ($daily)
                <div class="flex h-56 items-end gap-px" dir="ltr" role="img" aria-label="{{ $hourly ? 'الزوار ساعة بساعة' : 'الزوار يوم بيوم' }}">
                    @foreach ($daily as $d)
                        <div class="group flex h-full min-w-0 flex-1 flex-col items-center justify-end" title="{{ $d['title'] }}: {{ $d['users'] }} زائر · {{ $d['sessions'] }} زيارة">
                            @if ($d['users'] > 0 && ($n <= 31 || $d['users'] === $max))
                                <span class="mb-1 text-xs leading-none font-bold text-zinc-700">{{ $d['users'] }}</span>
                            @endif
                            <div class="w-[70%] max-w-10 rounded-t bg-brand-600/85 group-hover:bg-brand-600" style="height: {{ max($d['users'] / $max * 88, 0.6) }}%"></div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-1 flex gap-px border-t border-zinc-200 pt-1.5" dir="ltr">
                    @foreach ($daily as $d)
                        <span class="flex min-w-0 flex-1 flex-col items-center overflow-visible leading-tight whitespace-nowrap">
                            @if ($d['show'])
                                <span class="text-xs font-semibold text-zinc-700">{{ $d['label'] }}</span>
                                @if ($d['sub'])
                                    <span class="text-[11px] text-zinc-400">{{ $d['sub'] }}</span>
                                @endif
                            @endif
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-zinc-500">مفيش بيانات في الفترة دي لسه.</p>
            @endif
        </section>

        @php
            $blocks = [
                ['title' => 'الزوار جايين منين', 'items' => $report['channels'], 'unit' => 'زيارة'],
                ['title' => 'المصدر بالتفصيل', 'items' => $report['sources'], 'unit' => 'زيارة', 'ltr' => true],
                ['title' => 'نوع الجهاز', 'items' => $report['devices'], 'unit' => 'زائر'],
                ['title' => 'جداد ولا راجعين', 'items' => $report['newVsReturning'], 'unit' => 'زائر'],
                ['title' => 'المدن', 'items' => $report['cities'], 'unit' => 'زائر'],
                ['title' => 'الدول', 'items' => $report['countries'], 'unit' => 'زائر'],
            ];
        @endphp

        <div class="grid gap-6 lg:grid-cols-2">
            {{-- WhatsApp: clicks on any wa.me link of the site (the floating button, course pages, the company quote) --}}
            @if (isset($report['whatsapp']))
                @php $wa = $report['whatsapp']; @endphp
                <section class="card lg:col-span-2">
                    <h2 class="border-b border-zinc-100 px-5 py-4 font-bold">الضغط على الواتساب من الموقع</h2>
                    <div class="grid grid-cols-2 gap-px bg-zinc-100">
                        @foreach (['people' => 'عدد الناس اللي ضغطوا', 'clicks' => 'عدد الضغطات'] as $key => $label)
                            @php $change = GA::change($wa[$key]['now'], $wa[$key]['before']); @endphp
                            <div class="bg-white px-5 py-4">
                                <div class="text-xs text-zinc-500">{{ $label }}</div>
                                <div class="text-2xl font-extrabold">{{ $fmt($wa[$key]['now']) }}</div>
                                <div class="text-xs text-zinc-400">{{ $days === 1 ? 'امبارح' : 'الفترة اللي قبلها' }}: {{ $fmt($wa[$key]['before']) }}
                                    @if (! is_null($change))
                                        <span @class(['font-bold', 'text-emerald-600' => $change >= 0, 'text-red-600' => $change < 0]) dir="ltr">({{ $change >= 0 ? '+' : '' }}{{ $change }}%)</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if ($wa['pages'] || $wa['sources'])
                        <div class="grid gap-px border-t border-zinc-100 bg-zinc-100 lg:grid-cols-2">
                            @foreach ([['title' => 'ضغطوا من أنهي صفحة', 'rows' => $wa['pages'], 'path' => true], ['title' => 'جايين من أنهي مصدر', 'rows' => $wa['sources'], 'path' => false]] as $t)
                                <table class="w-full bg-white text-sm">
                                    <thead class="text-xs text-zinc-500">
                                        <tr><th class="px-5 py-2 text-start font-semibold">{{ $t['title'] }}</th><th class="px-5 py-2 text-end font-semibold">ناس</th><th class="px-5 py-2 text-end font-semibold">ضغطات</th></tr>
                                    </thead>
                                    <tbody class="divide-y divide-zinc-100">
                                        @forelse ($t['rows'] as $r)
                                            <tr>
                                                <td class="px-5 py-2 font-mono text-xs break-all text-zinc-700" dir="ltr">{{ $t['path'] ? urldecode($r['label']) : GA::label($r['label']) }}</td>
                                                <td class="px-5 py-2 text-end font-bold">{{ $fmt($r['people']) }}</td>
                                                <td class="px-5 py-2 text-end text-zinc-500">{{ $fmt($r['clicks']) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="3" class="px-5 py-4 text-center text-zinc-500">مفيش لسه.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            @endforeach
                        </div>
                    @else
                        <p class="border-t border-zinc-100 px-5 py-4 text-sm text-zinc-500">محدش ضغط على الواتساب في الفترة دي لسه.</p>
                    @endif
                </section>
            @endif

            <div class="lg:col-span-2">@include('admin.partials.whatsapp-sources')</div>

            {{-- leads --}}
            <section class="card lg:col-span-2">
                <h2 class="border-b border-zinc-100 px-5 py-4 font-bold">التحويلات (العملاء المحتملين)</h2>
                @if ($report['leads'])
                    <div class="grid grid-cols-[repeat(auto-fill,minmax(11rem,1fr))] gap-px bg-zinc-100">
                        @foreach ($report['leads'] as $l)
                            @php $change = GA::change($l['now'], $l['before']); @endphp
                            <div class="bg-white px-5 py-4">
                                <div class="truncate text-xs text-zinc-500">{{ $l['label'] }}</div>
                                <div class="text-xl font-extrabold">{{ $fmt($l['now']) }}</div>
                                <div class="text-xs text-zinc-400">{{ $days === 1 ? 'امبارح' : 'الفترة اللي قبلها' }}: {{ $fmt($l['before']) }}
                                    @if (! is_null($change))
                                        <span @class(['font-bold', 'text-emerald-600' => $change >= 0, 'text-red-600' => $change < 0]) dir="ltr">({{ $change >= 0 ? '+' : '' }}{{ $change }}%)</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="px-5 py-6 text-sm text-zinc-500">مفيش تحويلات اتسجلت في الفترة دي لسه.</p>
                @endif
            </section>

            {{-- leads by source: which source brought the bookings and WhatsApp clicks (GA4 sessionSourceMedium, grouped by LeadSource) --}}
            @if (isset($report['bySource']))
                <section class="card overflow-hidden lg:col-span-2">
                    <div class="border-b border-zinc-100 px-5 py-4">
                        <h2 class="font-bold">الطلبات حسب المصدر</h2>
                        <p class="mt-1 text-xs text-zinc-500">من Google Analytics، وبيعدّ أقل من الحقيقة لأن ناس بتقفل التتبع. لمصدر كل طلب بالظبط: خانة «جاي منين» في صفحة الطلبات.</p>
                    </div>
                    @if ($report['bySource'])
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-zinc-50 text-xs whitespace-nowrap text-zinc-500">
                                    <tr>
                                        <th class="px-5 py-2 text-start font-semibold">المصدر</th>
                                        <th class="px-5 py-2 text-end font-semibold">زيارات</th>
                                        <th class="px-5 py-2 text-end font-semibold">حجوزات وطلبات</th>
                                        <th class="px-5 py-2 text-end font-semibold">ضغطات واتساب</th>
                                        <th class="px-5 py-2 text-end font-semibold">ضغطات اتصال</th>
                                        <th class="px-5 py-2 text-end font-semibold">ملف الكورس</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-zinc-100">
                                    @foreach ($report['bySource'] as $r)
                                        <tr>
                                            <td class="px-5 py-2.5 whitespace-nowrap">
                                                <a href="{{ route('admin.inbox.index', ['source' => $r['group']]) }}" title="الطلبات اللي جاية من المصدر ده" class="hover:opacity-80">
                                                    <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold {{ \App\Support\LeadSource::badge($r['group']) }}">{{ $r['label'] }}</span>
                                                </a>
                                            </td>
                                            <td class="px-5 py-2.5 text-end text-zinc-600">{{ $fmt($r['sessions']) }}</td>
                                            <td class="px-5 py-2.5 text-end font-bold">{{ $fmt($r['forms']) }}</td>
                                            <td class="px-5 py-2.5 text-end font-bold">{{ $fmt($r['whatsapp']) }}</td>
                                            <td class="px-5 py-2.5 text-end text-zinc-600">{{ $fmt($r['calls']) }}</td>
                                            <td class="px-5 py-2.5 text-end text-zinc-600">{{ $fmt($r['pdf']) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="px-5 py-6 text-sm text-zinc-500">مفيش بيانات في الفترة دي لسه.</p>
                    @endif
                </section>
            @endif

            {{-- top pages --}}
            <section class="card lg:col-span-2">
                <h2 class="border-b border-zinc-100 px-5 py-4 font-bold">أكتر الصفحات زيارة</h2>
                <table class="w-full text-sm">
                    <thead class="text-xs text-zinc-500">
                        <tr><th class="px-5 py-2 text-start font-semibold">الصفحة</th><th class="px-5 py-2 text-end font-semibold">مشاهدات</th><th class="px-5 py-2 text-end font-semibold">زوار</th></tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($report['pages'] as $p)
                            <tr>
                                <td class="px-5 py-2"><a href="{{ url($p['path']) }}" target="_blank" rel="noopener" class="font-mono text-xs break-all text-zinc-700 hover:text-brand-600" dir="ltr">{{ urldecode($p['path']) }}</a></td>
                                <td class="px-5 py-2 text-end font-bold">{{ $fmt($p['views']) }}</td>
                                <td class="px-5 py-2 text-end text-zinc-500">{{ $fmt($p['users']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-5 py-6 text-center text-zinc-500">مفيش بيانات لسه.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            @foreach ($blocks as $b)
                @php $total = max(1, array_sum(array_column($b['items'], 'value'))); @endphp
                <section class="card">
                    <h2 class="border-b border-zinc-100 px-5 py-4 font-bold">{{ $b['title'] }}</h2>
                    <ul class="space-y-3 px-5 py-4">
                        @forelse ($b['items'] as $item)
                            @php $pct = round($item['value'] / $total * 100); @endphp
                            <li>
                                <div class="mb-1 flex items-center justify-between gap-3 text-sm">
                                    <span class="truncate" @if (! empty($b['ltr'])) dir="ltr" @endif>{{ GA::label($item['label']) }}</span>
                                    <span class="shrink-0 text-xs text-zinc-500">{{ $fmt($item['value']) }} {{ $b['unit'] }} · {{ $pct }}%</span>
                                </div>
                                <div class="h-2 rounded-full bg-zinc-100"><div class="h-2 rounded-full bg-brand-600" style="width: {{ max($pct, 1) }}%"></div></div>
                            </li>
                        @empty
                            <li class="text-sm text-zinc-500">مفيش بيانات لسه.</li>
                        @endforelse
                    </ul>
                </section>
            @endforeach
        </div>

        <p class="mt-6 text-xs text-zinc-400">الأرقام من Google Analytics 4 (Property {{ $propertyId }}) ومتخزنة ساعة. أرقام النهارده بتكمل على مدار اليوم، وجوجل ممكن ياخد لحد 24–48 ساعة علشان يثبّتها.</p>
    @endif
@endsection
