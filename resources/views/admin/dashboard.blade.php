@extends('admin.layout')

@section('title', 'الرئيسية')
@section('heading', 'أهلاً '.auth()->user()->name)

@section('content')
    <div class="grid gap-6 xl:grid-cols-3">
        <section class="xl:col-span-2">
            <h2 class="mb-3 text-sm font-bold text-zinc-500">المحتوى</h2>
            <div class="grid grid-cols-[repeat(auto-fill,minmax(12rem,1fr))] gap-3">
                @foreach ($cards as $card)
                    @php $res = $card['resource']; @endphp
                    <a href="{{ route('admin.resources.index', $res::$slug) }}" class="card group flex items-center gap-3 p-4 transition hover:border-brand-600/40 hover:shadow-md">
                        <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600 group-hover:bg-brand-600 group-hover:text-white">
                            <x-admin.icon :name="$res::$icon" />
                        </span>
                        <span class="min-w-0">
                            <span class="block text-xl leading-tight font-extrabold">{{ number_format($card['count']) }}</span>
                            <span class="block truncate text-xs text-zinc-500">{{ $res::$label }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>

        <div class="space-y-6">
            <section class="card">
                <div class="flex items-center justify-between border-b border-zinc-100 px-5 py-4">
                    <h2 class="font-bold">
                        أحدث الطلبات
                        @if ($unreadCount)
                            <span class="ms-1 rounded-full bg-brand-600 px-2 py-0.5 text-xs text-white">{{ $unreadCount }} غير مقروء</span>
                        @endif
                    </h2>
                    <a href="{{ route('admin.inbox.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">كل الطلبات</a>
                </div>
                <ul class="divide-y divide-zinc-100">
                    @forelse ($latest as $s)
                        <li>
                            <a href="{{ route('admin.inbox.show', $s) }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-zinc-50">
                                <span class="min-w-0">
                                    <span class="flex items-center gap-2 truncate text-sm font-semibold">
                                        @if (! $s->read_at)
                                            <span class="size-2 shrink-0 rounded-full bg-brand-600"></span>
                                        @endif
                                        {{ $s->name }}
                                    </span>
                                    <span class="block truncate text-xs text-zinc-500">{{ $s->typeLabel() }}{{ $s->course ? ' · '.$s->course->title : '' }}</span>
                                </span>
                                <span class="shrink-0 text-xs text-zinc-400">{{ $s->created_at->locale('ar')->diffForHumans() }}</span>
                            </a>
                        </li>
                    @empty
                        <li class="px-5 py-6 text-center text-sm text-zinc-500">مفيش طلبات لسه.</li>
                    @endforelse
                </ul>
                <a href="{{ route('admin.subscribers.index') }}" class="flex items-center gap-2 border-t border-zinc-100 px-5 py-3 text-sm text-zinc-600 hover:bg-zinc-50">
                    <x-admin.icon name="mail" class="size-4 text-brand-600" /> {{ number_format($subscribers) }} مشترك في النشرة
                </a>
            </section>

            @include('admin.partials.whatsapp-sources')

            <section class="card">
                <div class="flex items-center justify-between border-b border-zinc-100 px-5 py-4">
                    <h2 class="font-bold">الدفعات المفتوحة</h2>
                    <a href="{{ route('admin.resources.index', 'cohorts') }}" class="text-xs font-semibold text-brand-600 hover:underline">كل الدفعات</a>
                </div>
                <ul class="divide-y divide-zinc-100">
                    @forelse ($cohorts as $cohort)
                        <li>
                            <a href="{{ route('admin.resources.edit', ['cohorts', $cohort->id]) }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-zinc-50">
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-semibold">{{ $cohort->course?->title ?? $cohort->title }}</span>
                                    <span class="block text-xs text-zinc-500">{{ $cohort->start_label ?? $cohort->start_date?->format('Y-m-d') }}</span>
                                </span>
                                @if (! is_null($cohort->seats_left ?? null))
                                    <span class="shrink-0 rounded-full bg-brand-50 px-2 py-0.5 text-xs font-bold text-brand-700">{{ $cohort->seats_left }} مكان</span>
                                @endif
                            </a>
                        </li>
                    @empty
                        <li class="px-5 py-6 text-center text-sm text-zinc-500">مفيش دفعات مفتوحة.</li>
                    @endforelse
                </ul>
            </section>

            <section class="card p-5">
                <h2 class="mb-3 font-bold">إعدادات الموقع</h2>
                <div class="flex flex-wrap gap-2">
                    @foreach (\App\Http\Controllers\Admin\SettingsController::groups() as $key => $title)
                        <a href="{{ route('admin.settings.edit', $key) }}" class="rounded-full border border-zinc-200 px-3 py-1 text-xs font-semibold text-zinc-700 hover:border-brand-600 hover:text-brand-600">{{ $title }}</a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
