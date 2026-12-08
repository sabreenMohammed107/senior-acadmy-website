@extends('admin.layout')

@php
    $editing = (bool) $record;
    $title = $editing ? $r::title($record) : 'إضافة '.$r::$singular;
    // A course's parts (stages, projects, ...) open as tabs on the course's page.
    $related = $editing ? $r::related($record) : [];
    $page = $editing ? route('admin.resources.edit', [$r::$slug, $record->getKey()], false) : null;
    $sections = $r::sections();
@endphp

@section('title', $tab ? $tab['label'].' · '.$title : $title)
@section('heading', \Illuminate\Support\Str::limit($title, 60))

@section('content')
    <div class="mb-5 flex flex-wrap items-center gap-3">
        <a href="{{ $back['url'] }}" class="btn-secondary btn-sm">
            <x-admin.icon name="back" class="size-4" /> {{ \Illuminate\Support\Str::limit($back['label'], 40) }}
        </a>
        @if ($editing)
            <span class="text-xs text-zinc-400">آخر تعديل: {{ $record->updated_at?->diffForHumans() ?? '—' }}</span>
        @endif
    </div>

    @if ($related)
        <nav class="mb-5 flex flex-wrap gap-2" aria-label="أجزاء {{ $r::$singular }}">
            <a href="{{ $page }}" @class(['flex shrink-0 items-center gap-2 rounded-lg border px-3 py-2 text-sm font-semibold transition', 'border-brand-600 bg-brand-600 text-white' => ! $tab, 'border-zinc-200 bg-white text-zinc-700 hover:border-brand-600/40' => $tab])>
                <x-admin.icon :name="$r::$icon" class="size-4" /> بيانات ال{{ $r::$singular }}
            </a>
            @foreach ($related as $rel)
                @php $active = $tab && $tab['resource'] === $rel['resource']; @endphp
                <a href="{{ $page }}?tab={{ $rel['resource'] }}" @class(['flex shrink-0 items-center gap-2 rounded-lg border px-3 py-2 text-sm font-semibold transition', 'border-brand-600 bg-brand-600 text-white' => $active, 'border-zinc-200 bg-white text-zinc-700 hover:border-brand-600/40' => ! $active && $rel['count'], 'border-dashed border-zinc-200 bg-white text-zinc-400 hover:border-brand-600/40' => ! $active && ! $rel['count']])>
                    <x-admin.icon :name="\App\Admin\Registry::find($rel['resource'])::$icon" class="size-4" />
                    {{ $rel['label'] }}
                    <span @class(['rounded-full px-1.5 text-xs', 'bg-white/20' => $active, 'bg-zinc-100 text-zinc-500' => ! $active])>{{ $rel['count'] }}</span>
                </a>
            @endforeach
        </nav>
    @endif

    @if ($tab)
        {{-- One part of the record (e.g. the course's stages): its own table, with links that come back here. --}}
        @php
            $child = $tab['r'];
            $here = $page.'?tab='.$tab['resource'];
            $scope = [$tab['key'] => $record->getKey()];
        @endphp
        <div class="mb-4 flex flex-wrap items-center gap-3">
            <p class="text-sm text-zinc-500">{{ $tab['count'] }} {{ $child::$singular }} في «{{ \Illuminate\Support\Str::limit($title, 40) }}»</p>
            @if ($child::$copyable && $child::$creatable)
                {{-- Take another course's FAQs / blocks instead of writing them again. --}}
                <details class="group relative ms-auto" @if ($errors->has('from')) open @endif>
                    <summary class="btn-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                        <x-admin.icon name="copy" class="size-4" /> نسخ من {{ $r::$singular }} تاني
                    </summary>
                    <div class="card absolute end-0 z-20 mt-2 w-80 p-4 shadow-lg">
                        @if ($tab['sources'])
                            <form method="POST" action="{{ route('admin.resources.copy', $child::$slug) }}" class="space-y-3"
                                  data-confirm="هيتنسخ {{ $child::$label }} من ال{{ $r::$singular }} اللي اخترته لـ «{{ \Illuminate\Support\Str::limit($title, 40) }}». تكمّل؟">
                                @csrf
                                <input type="hidden" name="to" value="{{ $record->getKey() }}">
                                <input type="hidden" name="_return" value="{{ $here }}">
                                <div>
                                    <label for="copy-from" class="form-label">انسخ {{ $child::$label }} من</label>
                                    <select id="copy-from" name="from" class="form-input" required>
                                        @foreach ($tab['sources'] as $id => $name)
                                            <option value="{{ $id }}" @selected(old('from') == $id)>{{ $name }}</option>
                                        @endforeach
                                    </select>
                                    @error('from') <p class="form-error">{{ $message }}</p> @enderror
                                </div>
                                @if ($tab['count'])
                                    <label class="flex items-start gap-2 text-sm text-zinc-700">
                                        <input type="checkbox" name="replace" value="1" class="mt-0.5 rounded border-zinc-300 text-brand-600">
                                        <span>امسح الـ {{ $tab['count'] }} اللي هنا الأول <span class="block text-xs text-zinc-500">من غيرها الجديد بيتضاف بعد الموجود.</span></span>
                                    </label>
                                @endif
                                <button class="btn-primary w-full"><x-admin.icon name="copy" class="size-4" /> انسخ</button>
                            </form>
                        @else
                            <p class="text-sm text-zinc-500">مفيش {{ $r::$singular }} تاني فيه {{ $child::$label }} تتنسخ.</p>
                        @endif
                    </div>
                </details>
            @endif
            @if ($child::$creatable)
                <a href="{{ route('admin.resources.create', ['resource' => $child::$slug, 'return' => $here] + $scope) }}" @class(['btn-primary', 'ms-auto' => ! $child::$copyable])>
                    <x-admin.icon name="plus" class="size-4" /> إضافة {{ $child::$singular }}
                </a>
            @endif
        </div>
        @include('admin.resources.table', [
            'r' => $child, 'records' => $tab['records'], 'return' => $here, 'scope' => $scope,
            'hide' => \Illuminate\Support\Str::camel(\Illuminate\Support\Str::beforeLast($tab['key'], '_id')).'.',
        ])
    @else
        @if (count($sections) > 2)
            {{-- Long forms: jump to a section. --}}
            <div class="mb-4 flex flex-wrap gap-2 text-sm">
                @foreach (array_keys($sections) as $i => $section)
                    @if ($section !== '')
                        <a href="#section-{{ $i }}" class="rounded-full bg-white px-3 py-1 font-semibold text-zinc-600 ring-1 ring-zinc-200 hover:text-brand-600">{{ $section }}</a>
                    @endif
                @endforeach
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data"
              action="{{ $editing ? route('admin.resources.update', [$r::$slug, $record->getKey()]) : route('admin.resources.store', $r::$slug) }}"
              @if ($editing) data-copy-except="{{ $record->getKey() }}" @endif
              class="space-y-6">
            @csrf
            @if ($editing) @method('PUT') @endif
            {{-- What each field held when this page opened; saving over a change made since then is refused. --}}
            @if (! empty($versions)) <input type="hidden" name="_versions" value="{{ $versions }}"> @endif
            @if (request('return')) <input type="hidden" name="_return" value="{{ request('return') }}"> @endif

            @foreach ($sections as $section => $fields)
                @php
                    $copyable = $copyFrom ? array_values(array_filter($fields, fn ($f) => $r::canCopyField($f))) : [];
                    $skipped = $copyable ? array_values(array_filter($fields, fn ($f) => ! $r::canCopyField($f))) : [];
                @endphp
                <section class="card scroll-mt-20" id="section-{{ $loop->index }}">
                    @if ($section !== '' || $copyable)
                        <div class="flex flex-wrap items-center gap-3 border-b border-zinc-100 px-5 py-2.5">
                            <h2 class="py-1 font-bold">{{ $section }}</h2>
                            @if ($copyable)
                                {{-- Take this section's values from another course; they land in the form and are saved with it. --}}
                                <span data-copy-status class="text-xs font-semibold text-emerald-700" role="status"></span>
                                <details data-copy-box class="relative ms-auto">
                                    <summary class="btn-secondary btn-sm cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                                        <x-admin.icon name="copy" class="size-4" /> نسخ من {{ $r::$singular }} تاني
                                    </summary>
                                    {{-- No name attributes: nothing in here is sent with the form. --}}
                                    <div class="card absolute end-0 z-30 mt-2 w-80 space-y-3 p-4 shadow-lg">
                                        <div>
                                            <label for="copy-from-{{ $loop->index }}" class="form-label">انسخ «{{ $section }}» من</label>
                                            <select id="copy-from-{{ $loop->index }}" data-copy-from class="form-input">
                                                @foreach ($copyFrom as $id => $name)
                                                    <option value="{{ $id }}">{{ $name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <fieldset>
                                            <legend class="form-label flex w-full items-center justify-between">
                                                الحقول
                                                <label class="flex items-center gap-1.5 text-xs font-normal text-zinc-500">
                                                    <input type="checkbox" data-copy-all checked class="size-3.5 accent-brand-600"> الكل
                                                </label>
                                            </legend>
                                            <div class="max-h-56 space-y-1 overflow-y-auto rounded-lg border border-zinc-200 p-2">
                                                @foreach ($copyable as $f)
                                                    <label class="flex items-center gap-2 rounded px-1.5 py-1 text-sm text-zinc-700 hover:bg-zinc-50">
                                                        <input type="checkbox" data-copy-field value="{{ $f->name }}" checked class="size-3.5 accent-brand-600"> {{ $f->label }}
                                                    </label>
                                                @endforeach
                                            </div>
                                            @if ($skipped)
                                                <p class="form-help">مش بيتنسخ: {{ collect($skipped)->pluck('label')->join('، ') }}.</p>
                                            @endif
                                        </fieldset>
                                        <p class="text-xs text-zinc-500">الحقول اللي هتختارها هتتملى هنا مكان اللي فيها، ومش هتتسجل غير لما تضغط حفظ.</p>
                                        <p data-copy-error class="form-error hidden"></p>
                                        <button type="button" data-copy-apply data-url="{{ route('admin.resources.copy-fields', $r::$slug) }}" class="btn-primary w-full">
                                            <x-admin.icon name="copy" class="size-4" /> انسخ
                                        </button>
                                    </div>
                                </details>
                            @endif
                        </div>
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
                <a href="{{ $back['url'] }}" class="text-sm font-semibold text-zinc-500 hover:text-zinc-800">إلغاء</a>
            </div>
        </form>

        @if ($editing && $r::$deletable)
            <form method="POST" action="{{ route('admin.resources.destroy', [$r::$slug, $record->getKey()]) }}" class="mt-4 flex justify-end"
                  data-confirm="متأكد إنك عايز تمسح «{{ \Illuminate\Support\Str::limit($title, 40) }}»؟ مش هينفع ترجعه.">
                @csrf @method('DELETE')
                @if (request('return')) <input type="hidden" name="_return" value="{{ request('return') }}"> @endif
                <button class="btn-danger btn-sm"><x-admin.icon name="trash" class="size-4" /> مسح {{ $r::$singular }}</button>
            </form>
        @endif
    @endif
@endsection
