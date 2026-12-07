@extends('admin.layout')

@php
    $filters = $r::filters();
    $scope = collect($filters)->keys()->filter(fn ($k) => filled(request($k)))->mapWithKeys(fn ($k) => [$k => request($k)])->all();
    $parentRes = null;
    $parentRecord = null;
    if ($r::$parent && filled(request($r::$parent))) {
        $parentSlug = \App\Admin\Registry::parentSlug($r);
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

    @include('admin.resources.table', ['r' => $r, 'records' => $records, 'scope' => $scope])

    @if ($records->hasPages())
        <div class="mt-4">{{ $records->links() }}</div>
    @endif
@endsection
