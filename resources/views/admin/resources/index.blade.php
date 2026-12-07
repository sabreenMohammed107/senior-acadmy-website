@extends('admin.layout')

@php
    $filters = $r::filters();
    $scope = collect($filters)->keys()->filter(fn ($k) => filled(request($k)))->mapWithKeys(fn ($k) => [$k => request($k)])->all();
    $parentRes = null;
    $parentRecord = null;
    if ($r::$parent && filled(request($r::$parent))) {
        $parentSlug = ['course_id' => 'courses', 'gallery_album_id' => 'gallery-albums', 'job_role_id' => 'job-roles'][$r::$parent] ?? null;
        if ($parentSlug) {
            $parentRes = \App\Admin\Registry::find($parentSlug);
            $parentRecord = $parentRes::$model::find(request($r::$parent));
        }
    }
@endphp

@section('title', $r::$label)
@section('heading', $r::$label)

@section('content')
    <div class="mb-5 flex flex-wrap items-center gap-3">
        @if ($parentRecord)
            <a href="{{ route('admin.resources.edit', [$parentRes::$slug, $parentRecord->getKey()]) }}" class="btn-secondary btn-sm">
                <x-admin.icon name="back" class="size-4" /> {{ $parentRes::title($parentRecord) }}
            </a>
        @endif
        <p class="text-sm text-zinc-500">{{ number_format($records->total()) }} {{ $r::$singular }}</p>
        @if ($r::$creatable)
            <a href="{{ route('admin.resources.create', ['resource' => $r::$slug] + $scope) }}" class="btn-primary ms-auto">
                <x-admin.icon name="plus" class="size-4" /> إضافة {{ $r::$singular }}
            </a>
        @endif
    </div>

    @if ($r::$search || $filters)
        <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-3">
            @if ($r::$search)
                <div class="relative min-w-56 flex-1">
                    <x-admin.icon name="search" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-zinc-400" />
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="بحث…" class="form-input ps-9">
                </div>
            @endif
            @foreach ($filters as $column => $filter)
                <label class="min-w-44">
                    <span class="sr-only">{{ $filter['label'] }}</span>
                    <select name="{{ $column }}" class="form-input" data-auto-submit>
                        <option value="">كل {{ $filter['label'] }}</option>
                        @foreach ($filter['options'] as $value => $text)
                            <option value="{{ $value }}" @selected((string) request($column) === (string) $value)>{{ $text }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
            <button class="btn-secondary">بحث</button>
            @if (request()->hasAny(array_merge(['q'], array_keys($filters))))
                <a href="{{ route('admin.resources.index', $r::$slug) }}" class="text-sm font-semibold text-zinc-500 hover:text-brand-600">مسح الفلاتر</a>
            @endif
        </form>
    @endif

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-50 text-xs font-bold text-zinc-500">
                    <tr>
                        <th class="px-4 py-3 text-start">#</th>
                        @foreach ($r::columns() as $column)
                            <th class="px-4 py-3 text-start whitespace-nowrap">{{ $column->label }}</th>
                        @endforeach
                        <th class="px-4 py-3"><span class="sr-only">إجراءات</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($records as $record)
                        @php $editUrl = route('admin.resources.edit', [$r::$slug, $record->getKey()]); @endphp
                        <tr class="hover:bg-zinc-50/70">
                            <td class="px-4 py-3 text-xs text-zinc-400">{{ $record->getKey() }}</td>
                            @foreach ($r::columns() as $i => $column)
                                @php $value = $column->value($record); @endphp
                                <td @class(['px-4 py-3 align-middle', 'font-semibold' => $i === 0]) @if ($column->ltr) dir="ltr" style="text-align:right" @endif>
                                    @switch($column->type)
                                        @case('image')
                                            @if ($value)
                                                <img src="{{ media_url($value) }}" alt="" class="size-11 rounded-lg border border-zinc-200 bg-zinc-100 object-cover" loading="lazy">
                                            @else
                                                <span class="grid size-11 place-items-center rounded-lg bg-zinc-100 text-zinc-300"><x-admin.icon name="photo" /></span>
                                            @endif
                                            @break
                                        @case('boolean')
                                            @if ($value)
                                                <span class="inline-flex size-6 items-center justify-center rounded-full bg-emerald-50 text-emerald-600"><x-admin.icon name="check" class="size-4" /></span>
                                            @else
                                                <span class="inline-flex size-6 items-center justify-center rounded-full bg-zinc-100 text-zinc-400"><x-admin.icon name="x" class="size-4" /></span>
                                            @endif
                                            @break
                                        @case('badge')
                                            @if (filled($value))
                                                <span class="inline-block rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap text-zinc-700">{{ $value }}</span>
                                            @endif
                                            @break
                                        @case('count')
                                            <span class="text-zinc-600">{{ $value }}</span>
                                            @break
                                        @default
                                            @if ($i === 0)
                                                <a href="{{ $editUrl }}" class="hover:text-brand-600">{{ $column->limit ? \Illuminate\Support\Str::limit(strip_tags((string) $value), $column->limit) : $value }}</a>
                                            @else
                                                <span class="text-zinc-600">{{ $column->limit ? \Illuminate\Support\Str::limit(strip_tags((string) $value), $column->limit) : $value }}</span>
                                            @endif
                                    @endswitch
                                </td>
                            @endforeach
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ $editUrl }}" class="rounded-md p-1.5 text-zinc-500 hover:bg-zinc-100 hover:text-brand-600" title="تعديل">
                                        <x-admin.icon name="pencil" class="size-4" />
                                    </a>
                                    @if ($r::$deletable)
                                        <form method="POST" action="{{ route('admin.resources.destroy', [$r::$slug, $record->getKey()]) }}" data-confirm="متأكد إنك عايز تمسح «{{ \Illuminate\Support\Str::limit($r::title($record), 40) }}»؟">
                                            @csrf @method('DELETE')
                                            <button class="rounded-md p-1.5 text-zinc-500 hover:bg-red-50 hover:text-red-600" title="مسح">
                                                <x-admin.icon name="trash" class="size-4" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($r::columns()) + 2 }}" class="px-4 py-12 text-center text-zinc-500">
                                مفيش بيانات هنا لسه.
                                @if ($r::$creatable)
                                    <a href="{{ route('admin.resources.create', ['resource' => $r::$slug] + $scope) }}" class="font-semibold text-brand-600 hover:underline">ضيف أول {{ $r::$singular }}</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($records->hasPages())
        <div class="mt-4">{{ $records->links() }}</div>
    @endif
@endsection
