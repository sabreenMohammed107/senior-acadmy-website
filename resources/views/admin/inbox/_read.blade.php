{{-- Shows whether the request is read; pressing it switches to the other. --}}
@php $read = (bool) $s->read_at; @endphp
<form method="POST" action="{{ route('admin.inbox.read', $s) }}" class="inline-block">
    @csrf @method('PATCH')
    <input type="hidden" name="read" value="{{ $read ? 0 : 1 }}">
    <button title="{{ $read ? 'دوس عشان ترجّعه غير مقروء' : 'دوس عشان تعلّمه مقروء' }}"
            @class(['inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-xs font-semibold whitespace-nowrap transition hover:border-brand-600', 'border-zinc-200 bg-white text-zinc-500' => $read, 'border-brand-600/40 bg-brand-50 text-brand-700' => ! $read])>
        @if ($read)
            <x-admin.icon name="check" class="size-3.5" /> مقروء
        @else
            <span class="size-2 rounded-full bg-brand-600"></span> غير مقروء
        @endif
    </button>
</form>
