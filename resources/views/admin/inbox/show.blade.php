@extends('admin.layout')

@php use App\Models\FormSubmission; @endphp

@section('title', $s->typeLabel().' · '.$s->name)
@section('heading', $s->typeLabel())

@section('content')
    <div class="mb-5">
        <a href="{{ route('admin.inbox.index', ['type' => $s->type]) }}" class="btn-secondary btn-sm">
            <x-admin.icon name="back" class="size-4" /> كل طلبات «{{ $s->typeLabel() }}»
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="card lg:col-span-2">
            <div class="flex flex-wrap items-center gap-3 border-b border-zinc-100 px-5 py-4">
                <div class="min-w-0">
                    <h2 class="text-lg font-extrabold">{{ $s->name ?: '—' }}</h2>
                    <p class="text-xs text-zinc-500">{{ local_time($s->created_at)->format('Y-m-d H:i') }} · {{ $s->created_at->locale('ar')->diffForHumans() }}</p>
                </div>
                <div class="ms-auto flex flex-wrap items-center gap-2">
                    @include('admin.inbox._read')
                    @if ($s->phone)
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', $s->phone) }}" class="btn-secondary btn-sm"><x-admin.icon name="phone" class="size-4" /> اتصال</a>
                        <a href="{{ $s->whatsappUrl() }}" target="_blank" rel="noopener" class="btn-secondary btn-sm"><x-admin.icon name="chat" class="size-4" /> واتساب</a>
                    @endif
                    @if ($s->email)
                        <a href="mailto:{{ $s->email }}" class="btn-secondary btn-sm"><x-admin.icon name="mail" class="size-4" /> إيميل</a>
                    @endif
                </div>
            </div>

            <dl class="divide-y divide-zinc-100 text-sm">
                @php
                    $rows = array_filter([
                        'الموبايل' => $s->phone,
                        'الإيميل' => $s->email,
                        'الكورس' => $s->course?->title,
                    ]) + $s->details();
                @endphp
                @foreach ($rows as $label => $value)
                    <div class="grid gap-1 px-5 py-3 sm:grid-cols-3">
                        <dt class="font-semibold text-zinc-500">{{ $label }}</dt>
                        <dd class="whitespace-pre-line text-zinc-900 sm:col-span-2" @if (preg_match('/^[\x20-\x7E]+$/', $value)) dir="ltr" style="text-align:right" @endif>
                            @if (preg_match('#^https?://#i', $value))
                                <a href="{{ $value }}" target="_blank" rel="noopener noreferrer" class="text-brand-600 hover:underline">{{ $value }}</a>
                            @else
                                {{ $value }}
                            @endif
                        </dd>
                    </div>
                @endforeach
                @if ($s->attachment)
                    <div class="grid gap-1 px-5 py-3 sm:grid-cols-3">
                        <dt class="font-semibold text-zinc-500">{{ $s->type === 'testimonial' ? 'الصورة' : 'الـ CV' }}</dt>
                        <dd class="sm:col-span-2">
                            <a href="{{ route('admin.inbox.attachment', $s) }}" class="btn-primary btn-sm"><x-admin.icon name="download" class="size-4" /> تحميل الملف</a>
                        </dd>
                    </div>
                @endif
                @if ($s->id_card)
                    <div class="grid gap-1 px-5 py-3 sm:grid-cols-3">
                        <dt class="font-semibold text-zinc-500">صورة البطاقة</dt>
                        <dd class="sm:col-span-2">
                            <a href="{{ route('admin.inbox.attachment', [$s, 'id-card']) }}" class="btn-primary btn-sm"><x-admin.icon name="download" class="size-4" /> تحميل صورة البطاقة</a>
                        </dd>
                    </div>
                @endif
                @if ($s->page)
                    <div class="grid gap-1 px-5 py-3 sm:grid-cols-3">
                        <dt class="font-semibold text-zinc-500">اتبعت من صفحة</dt>
                        <dd class="sm:col-span-2" dir="ltr" style="text-align:right"><a href="{{ url($s->page) }}" target="_blank" class="text-zinc-600 hover:text-brand-600">{{ $s->page }}</a></dd>
                    </div>
                @endif
            </dl>
        </section>

        <div class="space-y-6">
            <form method="POST" action="{{ route('admin.inbox.update', $s) }}" class="card space-y-4 p-5">
                @csrf @method('PUT')
                <div>
                    <label class="form-label" for="status">الحالة</label>
                    <select id="status" name="status" class="form-input">
                        @foreach (FormSubmission::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected($s->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label" for="notes">ملاحظات الفريق</label>
                    <textarea id="notes" name="notes" rows="5" class="form-input" placeholder="مثلاً: كلمته واتفقنا على دفعة مارس">{{ old('notes', $s->notes) }}</textarea>
                    <p class="form-help">بتظهر للأدمن بس.</p>
                </div>
                <button class="btn-primary w-full justify-center">حفظ</button>
            </form>

            <form method="POST" action="{{ route('admin.inbox.destroy', $s) }}" data-confirm="متأكد إنك عايز تمسح طلب «{{ $s->name }}»؟ {{ $s->attachment || $s->id_card ? 'الملفات المرفقة هتتمسح معاه. ' : '' }}مش هتقدر ترجعه.">
                @csrf @method('DELETE')
                <button class="btn-danger w-full justify-center"><x-admin.icon name="trash" class="size-4" /> مسح الطلب</button>
            </form>
        </div>
    </div>
@endsection
