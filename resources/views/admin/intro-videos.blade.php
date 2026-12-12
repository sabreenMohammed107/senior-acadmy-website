@extends('admin.layout')

@php
    use App\Models\VideoWatch;
    use App\Support\GoogleAnalytics as GA;

    $pct = fn ($n, $of) => $of ? round($n / $of * 100).'%' : '—';
    $devices = ['mobile' => 'موبايل', 'tablet' => 'تابلت', 'desktop' => 'كمبيوتر'];
    $link = fn (array $q = []) => route('admin.intro-videos', ['course' => $course, 'days' => $days, ...$q]);
@endphp

@section('title', 'الفيديوهات التعريفية')
@section('heading', 'الفيديوهات التعريفية')

@section('content')
    {{-- one tab per watched video --}}
    <div class="mb-4 flex flex-wrap gap-2">
        @foreach (VideoWatch::COURSES as $slug => $name)
            <a href="{{ route('admin.intro-videos', ['course' => $slug, 'days' => $days]) }}" dir="ltr"
               @class(['rounded-lg border px-4 py-2 text-sm font-bold', 'border-brand-600 bg-brand-600 text-white' => $slug === $course, 'border-zinc-200 bg-white text-zinc-700 hover:border-brand-600 hover:text-brand-600' => $slug !== $course])>{{ $name }}</a>
        @endforeach
    </div>

    @if (! $video)
        <section class="card p-6 text-sm leading-7 text-zinc-700">
            <h2 class="mb-2 font-bold">الكورس ده ملوش فيديو تعريفي على يوتيوب لسه</h2>
            <p>حط لينك يوتيوب في خانة "الفيديو التعريفي" في
                @if ($model)<a class="font-semibold text-brand-600 hover:underline" href="{{ route('admin.resources.edit', ['courses', $model->id]) }}">صفحة الكورس</a>@else صفحة الكورس @endif
                والمراقبة هتبدأ لوحدها. فيديوهات فيسبوك وملفات mp4 مش بتتراقب هنا.</p>
        </section>
    @else
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2">
                @foreach (GA::PERIODS as $p)
                    <a href="{{ $link(['days' => $p]) }}"
                       @class(['rounded-full border px-3 py-1 text-xs font-semibold', 'border-brand-600 bg-brand-600 text-white' => $p === $days, 'border-zinc-200 text-zinc-700 hover:border-brand-600 hover:text-brand-600' => $p !== $days])>{{ GA::periodLabel($p) }}</a>
                @endforeach
            </div>
            <a href="https://youtu.be/{{ $video }}" target="_blank" rel="noopener" class="text-xs font-semibold text-brand-600 hover:underline">افتح الفيديو @if ($duration) ({{ VideoWatch::clock($duration) }}) @endif ↗</a>
        </div>

        @php
            $cards = [
                ['ظهر لـ', number_format($stats['opened']), 'زيارة اتعرض فيها الفيديو'],
                ['شغّلوه', number_format($stats['plays']), $pct($stats['plays'], $stats['opened']).' من اللي ظهرلهم'],
                ['متوسط المشاهدة', VideoWatch::clock($stats['average']), $duration ? 'من '.VideoWatch::clock($duration) : 'دقيقة:ثانية'],
                ['كمّلوه للآخر', number_format($stats['completed']), $pct($stats['completed'], $stats['plays']).' من اللي شغّلوه'],
                ['ضغطوا واتساب', number_format($stats['whatsapp']), $pct($stats['whatsapp'], $stats['plays']).' من اللي شغّلوه'],
                ['إجمالي المشاهدة', number_format($stats['total'] / 60, 1), 'دقيقة'],
            ];
        @endphp
        <div class="mb-6 grid grid-cols-[repeat(auto-fill,minmax(10rem,1fr))] gap-3">
            @foreach ($cards as [$label, $value, $note])
                <div class="card p-4">
                    <div class="truncate text-xs text-zinc-500">{{ $label }}</div>
                    <div class="mt-1 text-2xl leading-tight font-extrabold">{{ $value }}</div>
                    <div class="mt-1 text-xs text-zinc-400">{{ $note }}</div>
                </div>
            @endforeach
        </div>

        {{-- where they stopped --}}
        @php $max = max([1, ...array_column($stops, 'count')]); $peak = collect($stops)->sortByDesc('count')->first(); @endphp
        <section class="card mb-6 p-5">
            <div class="mb-4 flex flex-wrap items-baseline justify-between gap-2">
                <h2 class="font-bold">وقفوا عند أنهي دقيقة</h2>
                @if ($peak && $peak['count'])
                    <span class="text-xs text-zinc-500">أكتر وقت بيقفلوا فيه: <b class="text-zinc-800">من {{ VideoWatch::clock($peak['from']) }} لـ {{ VideoWatch::clock($peak['to']) }}</b> · {{ $peak['count'] }} زيارة</span>
                @endif
            </div>
            @if ($peak && $peak['count'])
                <div class="flex h-40 items-end gap-px" dir="ltr">
                    @foreach ($stops as $s)
                        <div class="group flex h-full min-w-0 flex-1 flex-col items-center justify-end" title="من {{ VideoWatch::clock($s['from']) }} لـ {{ VideoWatch::clock($s['to']) }}: {{ $s['count'] }} زيارة">
                            @if ($s['count'])<span class="mb-1 text-xs leading-none font-bold text-zinc-700">{{ $s['count'] }}</span>@endif
                            <div class="w-[70%] max-w-10 rounded-t bg-brand-600/85 group-hover:bg-brand-600" style="height: {{ max($s['count'] / $max * 85, 0.6) }}%"></div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-1 flex gap-px border-t border-zinc-200 pt-1.5" dir="ltr">
                    @foreach ($stops as $s)
                        <span class="min-w-0 flex-1 text-center text-xs text-zinc-500">{{ VideoWatch::clock($s['from']) }}</span>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-zinc-500">مفيش بيانات في الفترة دي لسه.</p>
            @endif
        </section>

        {{-- visit by visit --}}
        <section class="card overflow-hidden">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-zinc-100 px-5 py-4">
                <h2 class="font-bold">كل زيارة لوحدها</h2>
                <a href="{{ $link($all ? [] : ['all' => 1]) }}" class="text-xs font-semibold text-brand-600 hover:underline">{{ $all ? 'اعرض اللي شغّلوا الفيديو بس' : 'اعرض كمان اللي ما شغّلوهوش' }}</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-sm">
                    <thead class="bg-zinc-50 text-xs font-bold whitespace-nowrap text-zinc-500">
                        <tr>
                            @foreach (['الوقت', 'الزائر', 'اتفرج', 'شاف من الفيديو', 'وقف عند', 'جاي من', 'الجهاز', 'بعدها'] as $th)
                                <th class="px-4 py-3 text-start">{{ $th }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 whitespace-nowrap">
                        @forelse ($visits as $v)
                            <tr class="hover:bg-zinc-50/70">
                                <td class="px-4 py-3 text-xs text-zinc-500" dir="ltr" style="text-align:right">{{ local_time($v->created_at)->format('j/n · H:i') }}</td>
                                <td class="px-4 py-3 font-semibold">
                                    @if ($v->submission)
                                        <a href="{{ route('admin.inbox.show', $v->submission) }}" class="hover:text-brand-600">{{ $v->submission->name ?: 'زائر '.$v->visitor_no }}</a>
                                        <span class="block text-xs font-normal text-zinc-500" dir="ltr" style="text-align:right">{{ $v->submission->phone }}</span>
                                    @else
                                        زائر {{ $v->visitor_no }}
                                    @endif
                                    @if ($v->is_staff)<span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs text-zinc-500" title="مش محسوبة في الأرقام">أدمن</span>@endif
                                </td>
                                @if ($v->played_at)
                                    <td class="px-4 py-3 font-bold">{{ VideoWatch::clock($v->seconds) }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <div class="h-2 w-20 rounded-full bg-zinc-100"><div class="h-2 rounded-full bg-brand-600" style="width: {{ $v->percent() }}%"></div></div>
                                            <span class="text-xs text-zinc-600">{{ $v->percent() }}%</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-zinc-600">{{ $v->completed ? 'كمّله' : VideoWatch::clock($v->last_position) }}</td>
                                @else
                                    <td colspan="3" class="px-4 py-3 text-zinc-400">ظهرله وما شغّلوش</td>
                                @endif
                                <td class="max-w-56 truncate px-4 py-3 text-xs text-zinc-600" title="{{ $v->source }}">@if ($v->source)<bdi>{{ $v->source }}</bdi>@else دخول مباشر @endif</td>
                                <td class="px-4 py-3 text-xs text-zinc-600">{{ $devices[$v->device] ?? '—' }}</td>
                                <td class="px-4 py-3 text-xs">{{ collect([$v->whatsapp_at ? 'ضغط واتساب' : null, $v->submission ? 'بعت فورم' : null])->filter()->implode(' · ') ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-12 text-center text-zinc-500">مفيش مشاهدات في الفترة دي لسه.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        @if ($visits->hasPages())<div class="mt-4">{{ $visits->links() }}</div>@endif

        <p class="mt-6 text-xs leading-6 text-zinc-400">"اتفرج" هو الوقت اللي الفيديو كان شغال فيه فعلًا، من غير الوقوف والأجزاء اللي اتخطاها. "زائر" رقم للمتصفح مش للشخص، وبيتحول لاسمه لو بعت فورم. "كمّلوه" يعني شاف 90% أو أكتر. مشاهداتك وإنت داخل كأدمن بتظهر في القايمة ومش محسوبة في الأرقام.</p>
    @endif
@endsection
