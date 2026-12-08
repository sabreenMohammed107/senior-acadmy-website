{{-- "Copy from": fills this one field with another record's value (e.g. another course's audience). Expects $field, $copyFrom, $r. --}}
<details data-copy-one class="relative shrink-0">
    <summary class="flex cursor-pointer list-none items-center gap-1 rounded-md px-1.5 py-0.5 text-xs font-semibold text-zinc-400 hover:bg-zinc-100 hover:text-brand-600 [&::-webkit-details-marker]:hidden"
             title="انسخ «{{ $field->label }}» من {{ $r::$singular }} تاني">
        <x-admin.icon name="copy" class="size-3.5" /> نسخ من
    </summary>
    <div class="card absolute end-0 z-30 mt-1 max-h-72 w-64 overflow-y-auto p-1 shadow-lg">
        <p class="px-2 pb-1 pt-1.5 text-[11px] font-semibold text-zinc-400">انسخ «{{ \Illuminate\Support\Str::limit($field->label, 30) }}» من</p>
        @foreach ($copyFrom as $copyId => $copyTitle)
            <button type="button" data-copy-pick="{{ $copyId }}" data-url="{{ route('admin.resources.copy-fields', $r::$slug) }}"
                    class="block w-full truncate rounded px-2 py-1.5 text-start text-sm text-zinc-700 hover:bg-brand-50 hover:text-brand-700">{{ $copyTitle }}</button>
        @endforeach
    </div>
</details>
