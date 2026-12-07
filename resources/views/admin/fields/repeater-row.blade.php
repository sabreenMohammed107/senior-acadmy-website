{{-- One row of a repeater/tuple/keyValue field. Expects $field, $index, $row. --}}
@php
    $count = count($field->subfields);
    $grid = match (true) { $count >= 4 => 'sm:grid-cols-2 lg:grid-cols-4', $count === 3 => 'sm:grid-cols-3', $count === 2 => 'sm:grid-cols-2', default => '' };
@endphp
<div data-row class="flex items-start gap-2 rounded-lg border border-zinc-200 bg-white p-2.5">
    <div class="grid flex-1 gap-2 {{ $grid }}">
        @foreach ($field->subfields as $i => $sub)
            @php
                $key = $field->tuple ? $i : $sub->name;
                $subName = $field->name.'['.$index.']['.$key.']';
                $subValue = $row[$key] ?? '';
            @endphp
            <label class="block min-w-0 @if ($sub->type === 'textarea') sm:col-span-full @endif">
                <span class="mb-1 block text-[11px] font-semibold text-zinc-500">{{ $sub->label }}</span>
                @if ($sub->type === 'textarea')
                    <textarea name="{{ $subName }}" rows="{{ min($sub->rows, 3) }}" class="form-input py-1.5" @if ($sub->ltr) dir="ltr" @endif>{{ $subValue }}</textarea>
                @elseif ($sub->type === 'select')
                    <select name="{{ $subName }}" class="form-input py-1.5">
                        <option value="">—</option>
                        @foreach ($sub->options as $optValue => $optLabel)
                            <option value="{{ $optValue }}" @selected((string) $subValue === (string) $optValue)>{{ $optLabel }}</option>
                        @endforeach
                    </select>
                @else
                    <input name="{{ $subName }}" value="{{ $subValue }}" type="{{ $sub->type === 'number' ? 'number' : 'text' }}"
                           @if ($sub->suggestions) list="f-{{ preg_replace('/[^a-z0-9_-]/i', '-', $field->name) }}-{{ $sub->name }}-list" @endif
                           class="form-input py-1.5" @if ($sub->ltr || in_array($sub->type, ['number', 'url'])) dir="ltr" @endif>
                @endif
            </label>
        @endforeach
    </div>
    <div class="flex shrink-0 flex-col gap-0.5 pt-5">
        <button type="button" data-up class="rounded p-1 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700" title="لفوق"><x-admin.icon name="up" class="size-3.5" /></button>
        <button type="button" data-down class="rounded p-1 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-700" title="لتحت"><x-admin.icon name="down" class="size-3.5" /></button>
        <button type="button" data-remove class="rounded p-1 text-zinc-400 hover:bg-red-50 hover:text-red-600" title="مسح"><x-admin.icon name="trash" class="size-3.5" /></button>
    </div>
</div>
