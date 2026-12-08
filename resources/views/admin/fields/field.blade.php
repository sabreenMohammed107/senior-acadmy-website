{{-- One form field. Expects $field (App\Admin\Field) and $value (already in form shape); with $r and $copyFrom, a "copy from" menu. --}}
@php
    $name = $field->name;
    $input = $field->inputName();
    $id = 'f-'.preg_replace('/[^a-z0-9_-]/i', '-', $name);
    $hasError = $errors->has($input) || $errors->has($name.'.*');
    // $fresh: rendered for another record's values (copied into the form), never the last request's input.
    $old = ($fresh ?? false) ? $value : old($name, $value);
    $dir = $field->ltr ? 'ltr' : null;
    $copyOne = ! empty($copyFrom) && isset($r) && $r::canCopyField($field);
@endphp

<div data-field="{{ $name }}" @class(['md:col-span-2' => $field->wide || in_array($field->type, ['repeater', 'keyValue', 'image', 'file'])])>
    @if ($field->type === 'boolean')
        <input type="hidden" name="{{ $name }}" value="0">
        <div class="flex items-start gap-2">
            <label class="flex flex-1 cursor-pointer items-start gap-3 rounded-lg border border-zinc-200 px-3 py-2.5 hover:bg-zinc-50">
                <input type="checkbox" id="{{ $id }}" name="{{ $name }}" value="1" @checked((bool) $old) class="mt-0.5 size-4 rounded border-zinc-300 accent-brand-600">
                <span>
                    <span class="block text-sm font-semibold text-zinc-800">{{ $field->label }}</span>
                    @if ($field->help) <span class="form-help block">{{ $field->help }}</span> @endif
                </span>
            </label>
            @if ($copyOne) <div class="pt-2.5">@include('admin.fields.copy-one')</div> @endif
        </div>
    @else
        <div class="mb-1.5 flex items-center justify-between gap-2">
            <label for="{{ $id }}" class="form-label mb-0">
                {{ $field->label }}
                @if ($field->required) <span class="text-brand-600">*</span> @endif
            </label>
            @if ($copyOne) @include('admin.fields.copy-one') @endif
        </div>

        @switch($field->type)
            @case('textarea')
            @case('html')
            @case('lines')
            @case('json')
                <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $field->rows }}" @if ($dir) dir="ltr" @endif
                          placeholder="{{ $field->placeholder }}" @class(['form-input leading-relaxed', 'font-mono text-xs' => in_array($field->type, ['json', 'html'])])
                          @if ($hasError) aria-invalid="true" @endif>{{ $old }}</textarea>
                @break

            @case('select')
            @case('belongsTo')
                <select id="{{ $id }}" name="{{ $name }}" class="form-input" @if ($hasError) aria-invalid="true" @endif>
                    <option value="">— اختار —</option>
                    @foreach ($field->type === 'select' ? $field->options : $field->relationOptions() as $optValue => $optLabel)
                        <option value="{{ $optValue }}" @selected((string) $old === (string) $optValue)>{{ $optLabel }}</option>
                    @endforeach
                </select>
                @break

            @case('color')
                <div class="flex items-center gap-2">
                    <span data-color-swatch class="size-9 shrink-0 rounded-lg border border-zinc-300" style="background: {{ $old ?: 'transparent' }}"></span>
                    <input id="{{ $id }}" name="{{ $name }}" type="text" value="{{ $old }}" dir="ltr" placeholder="#A50000" class="form-input font-mono" data-color-input>
                </div>
                @break

            @case('image')
            @case('file')
                <div class="flex flex-wrap items-start gap-4 rounded-lg border border-dashed border-zinc-300 p-3">
                    @if ($field->type === 'image')
                        <img id="{{ $id }}-preview" src="{{ $value ? media_url($value) : '' }}" alt=""
                             @class(['h-24 max-w-48 rounded-lg border border-zinc-200 bg-zinc-50 object-contain', 'hidden' => ! $value])>
                    @endif
                    <div class="min-w-0 flex-1 space-y-2">
                        @if ($value)
                            <a href="{{ media_url($value) }}" target="_blank" class="block truncate text-xs text-zinc-500 hover:text-brand-600" dir="ltr">{{ $value }}</a>
                        @endif
                        <input id="{{ $id }}" name="{{ $input }}" type="file"
                               accept="{{ $field->type === 'image' ? 'image/*' : '.pdf,.doc,.docx,.zip' }}"
                               @if ($field->type === 'image') data-preview="{{ $id }}-preview" @endif
                               class="block w-full text-sm text-zinc-600 file:me-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
                        @if ($value && ! $field->required)
                            <label class="flex items-center gap-2 text-xs text-zinc-600">
                                <input type="checkbox" name="{{ $name }}__remove" value="1" class="size-3.5 accent-brand-600"> شيل الملف الحالي
                            </label>
                        @endif
                    </div>
                </div>
                @break

            @case('repeater')
            @case('keyValue')
                @php
                    $rows = is_array($old) ? array_values($old) : [];
                @endphp
                <div data-repeater class="rounded-lg border border-zinc-200 bg-zinc-50/60 p-3">
                    <div data-rows class="space-y-2">
                        @foreach ($rows as $index => $row)
                            @include('admin.fields.repeater-row', ['field' => $field, 'index' => $index, 'row' => (array) $row])
                        @endforeach
                    </div>
                    <template data-template>
                        @include('admin.fields.repeater-row', ['field' => $field, 'index' => '__INDEX__', 'row' => []])
                    </template>
                    @foreach ($field->subfields as $sub)
                        @if ($sub->suggestions)
                            <datalist id="{{ $id }}-{{ $sub->name }}-list">
                                @foreach ($sub->suggestions as $suggestion)
                                    <option value="{{ $suggestion }}">
                                @endforeach
                            </datalist>
                        @endif
                    @endforeach
                    <button type="button" data-add class="btn-secondary btn-sm mt-3">
                        <x-admin.icon name="plus" class="size-4" /> إضافة عنصر
                    </button>
                </div>
                @break

            @default
                @php
                    $type = match ($field->type) { 'number' => 'number', 'url' => 'url', 'email' => 'email', 'password' => 'password', 'date' => 'date', default => 'text' };
                @endphp
                <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $field->type === 'password' ? '' : $old }}"
                       @if ($dir) dir="ltr" @endif
                       @if ($field->placeholder) placeholder="{{ $field->placeholder }}" @endif
                       @if ($field->suggestions) list="{{ $id }}-list" @endif
                       @if ($field->type === 'password') autocomplete="new-password" @endif
                       class="form-input" @if ($hasError) aria-invalid="true" @endif>
                @if ($field->suggestions)
                    <datalist id="{{ $id }}-list">
                        @foreach ($field->suggestions as $suggestion)
                            <option value="{{ $suggestion }}">
                        @endforeach
                    </datalist>
                @endif
        @endswitch

        @if ($field->help)
            <p class="form-help" @if (str_contains($field->help, '.') && ! preg_match('/\p{Arabic}/u', $field->help)) dir="ltr" style="text-align:right" @endif>{{ $field->help }}</p>
        @endif
    @endif

    @error($input) <p class="form-error">{{ $message }}</p> @enderror
    @if ($errors->has($name.'.*')) <p class="form-error">{{ $errors->first($name.'.*') }}</p> @endif
</div>
