@extends('admin.layout')

@php
    $editing = (bool) $record;
    $title = $editing ? $r::title($record) : 'إضافة '.$r::$singular;
    $backParams = ['resource' => $r::$slug];
    if ($r::$parent) {
        $parentId = $record?->{$r::$parent} ?? ($defaults[$r::$parent] ?? null);
        if ($parentId) $backParams[$r::$parent] = $parentId;
    }
@endphp

@section('title', $title)
@section('heading', \Illuminate\Support\Str::limit($title, 60))

@section('content')
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.resources.index', $backParams) }}" class="btn-secondary btn-sm">
            <x-admin.icon name="back" class="size-4" /> {{ $r::$label }}
        </a>
        @if ($editing)
            <span class="text-xs text-zinc-400">آخر تعديل: {{ $record->updated_at?->diffForHumans() ?? '—' }}</span>
        @endif
    </div>

    @if ($editing && ($related = $r::related($record)))
        <div class="mb-6 grid grid-cols-[repeat(auto-fill,minmax(11rem,1fr))] gap-3">
            @foreach ($related as $rel)
                @php $relRes = \App\Admin\Registry::find($rel['resource']); @endphp
                <div class="card flex items-center gap-3 p-3">
                    <a href="{{ route('admin.resources.index', ['resource' => $rel['resource'], $rel['key'] => $record->getKey()]) }}" class="flex min-w-0 flex-1 items-center gap-2 hover:text-brand-600">
                        <span class="grid size-9 shrink-0 place-items-center rounded-lg bg-brand-50 text-brand-600"><x-admin.icon :name="$relRes::$icon" class="size-4" /></span>
                        <span class="min-w-0">
                            <span class="block text-lg leading-tight font-extrabold">{{ $rel['count'] }}</span>
                            <span class="block truncate text-xs text-zinc-500">{{ $rel['label'] }}</span>
                        </span>
                    </a>
                    @if ($relRes::$creatable)
                        <a href="{{ route('admin.resources.create', ['resource' => $rel['resource'], $rel['key'] => $record->getKey()]) }}" class="rounded-md p-1 text-zinc-400 hover:bg-zinc-100 hover:text-brand-600" title="إضافة">
                            <x-admin.icon name="plus" class="size-4" />
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $editing ? route('admin.resources.update', [$r::$slug, $record->getKey()]) : route('admin.resources.store', $r::$slug) }}"
          class="space-y-6">
        @csrf
        @if ($editing) @method('PUT') @endif

        @foreach ($r::sections() as $section => $fields)
            <section class="card">
                @if ($section !== '')
                    <h2 class="border-b border-zinc-100 px-5 py-3.5 font-bold">{{ $section }}</h2>
                @endif
                <div class="grid gap-5 p-5 md:grid-cols-2">
                    @foreach ($fields as $field)
                        @include('admin.fields.field', ['field' => $field, 'value' => $field->formValue($record, $defaults)])
                    @endforeach
                </div>
            </section>
        @endforeach

        <div class="sticky bottom-0 z-10 -mx-4 flex flex-wrap items-center gap-3 border-t border-zinc-200 bg-zinc-100/95 px-4 py-3 backdrop-blur sm:-mx-6 sm:px-6">
            <button class="btn-primary"><x-admin.icon name="check" class="size-4" /> حفظ</button>
            <button name="_after" value="edit" class="btn-secondary">حفظ وكمّل تعديل</button>
            <a href="{{ route('admin.resources.index', $backParams) }}" class="text-sm font-semibold text-zinc-500 hover:text-zinc-800">إلغاء</a>
        </div>
    </form>

    @if ($editing && $r::$deletable)
        <form method="POST" action="{{ route('admin.resources.destroy', [$r::$slug, $record->getKey()]) }}" class="mt-4 flex justify-end"
              data-confirm="متأكد إنك عايز تمسح «{{ \Illuminate\Support\Str::limit($title, 40) }}»؟ مش هينفع ترجعه.">
            @csrf @method('DELETE')
            <button class="btn-danger btn-sm"><x-admin.icon name="trash" class="size-4" /> مسح {{ $r::$singular }}</button>
        </form>
    @endif
@endsection
