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
                    {{ $p === 1 ? 'النهارده' : 'آخر '.$p.' يوم' }}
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

        {{-- visitors per day --}}
        @php
            $daily = $report['daily'];
            $max = max([1, ...array_column($daily, 'users')]);
            $n = max(1, count($daily));
            $w = 100 / $n;
        @endphp
        <section class="card mb-6 p-5">
            <h2 class="mb-4 font-bold">{{ ! empty($report['hourly']) ? 'الزوار ساعة بساعة (النهارده)' : 'الزوار يوم بيوم' }}</h2>
            @if ($daily)
                <svg viewBox="0 0 100 40" preserveAspectRatio="none" class="h-48 w-full" role="img" aria-label="الزوار يوم بيوم">
                    @foreach ($daily as $i => $d)
                        @php $h = $d['users'] / $max * 38; @endphp
                        <rect x="{{ $i * $w + $w * 0.15 }}" y="{{ 40 - $h }}" width="{{ $w * 0.7 }}" height="{{ max($h, 0.3) }}" rx="0.4" fill="#a50000" opacity="0.85">
                            <title>{{ $d['date'] }}: {{ $d['users'] }} زائر · {{ $d['sessions'] }} زيارة</title>
                        </rect>
                    @endforeach
                </svg>
                <div class="mt-2 flex justify-between text-xs text-zinc-400" dir="ltr">
                    <span>{{ $daily[0]['date'] }}</span>
                    <span>{{ ! empty($report['hourly']) ? 'أعلى ساعة' : 'أعلى يوم' }}: {{ $max }} زائر</span>
                    <span>{{ end($daily)['date'] }}</span>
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
