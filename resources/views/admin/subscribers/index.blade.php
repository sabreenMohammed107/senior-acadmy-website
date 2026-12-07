@extends('admin.layout')

@php
    use App\Models\NewsletterSubscriber;
    $state = request('state', 'active');
@endphp

@section('title', 'مشتركين النشرة')
@section('heading', 'مشتركين النشرة')

@section('content')
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <p class="text-sm text-zinc-500">
            <b class="text-zinc-900">{{ number_format($counts['active']) }}</b> مشترك
            @if ($counts['all'] > $counts['active'])
                · {{ number_format($counts['all'] - $counts['active']) }} لغوا اشتراكهم
            @endif
        </p>
        <a href="{{ route('admin.settings.edit', 'footer') }}" class="text-sm font-semibold text-brand-600 hover:underline ms-auto">تعديل نصوص النشرة ومواضيعها</a>
    </div>

    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-3">
        <div class="relative min-w-56 flex-1">
            <x-admin.icon name="search" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-zinc-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="بحث بالإيميل…" class="form-input ps-9" dir="ltr" style="text-align:right">
        </div>
        <label class="min-w-44">
            <span class="sr-only">الموضوع</span>
            <select name="topic" class="form-input" data-auto-submit>
                <option value="">كل المواضيع</option>
                @foreach ($topics as $value => $label)
                    <option value="{{ $value }}" @selected(request('topic') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label class="min-w-40">
            <span class="sr-only">اشترك من</span>
            <select name="source" class="form-input" data-auto-submit>
                <option value="">كل الأماكن</option>
                @foreach (NewsletterSubscriber::SOURCES as $value => $label)
                    <option value="{{ $value }}" @selected(request('source') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label class="min-w-36">
            <span class="sr-only">الحالة</span>
            <select name="state" class="form-input" data-auto-submit>
                <option value="active" @selected($state === 'active')>المشتركين</option>
                <option value="unsubscribed" @selected($state === 'unsubscribed')>اللي لغوا</option>
                <option value="all" @selected($state === 'all')>الكل</option>
            </select>
        </label>
        <button class="btn-secondary">بحث</button>
        <a href="{{ route('admin.subscribers.export', request()->only(['q', 'topic', 'source', 'state'])) }}" class="btn-secondary ms-auto">
            <x-admin.icon name="download" class="size-4" /> تصدير Excel
        </a>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-50 text-xs font-bold text-zinc-500">
                    <tr>
                        <th class="px-4 py-3 text-start">الإيميل</th>
                        <th class="px-4 py-3 text-start">المواضيع</th>
                        <th class="px-4 py-3 text-start">اشترك من</th>
                        <th class="px-4 py-3 text-start">التاريخ</th>
                        <th class="px-4 py-3"><span class="sr-only">إجراءات</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($subscribers as $sub)
                        <tr @class(['hover:bg-zinc-50/70', 'opacity-60' => $sub->unsubscribed_at])>
                            <td class="px-4 py-3 font-semibold" dir="ltr" style="text-align:right">
                                <a href="mailto:{{ $sub->email }}" class="hover:text-brand-600">{{ $sub->email }}</a>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @foreach ($sub->topics ?? [] as $t)
                                        <span class="rounded-full bg-zinc-100 px-2 py-0.5 text-xs font-semibold text-zinc-700">{{ $topics[$t] ?? $t }}</span>
                                    @endforeach
                                    @foreach ($sub->job_roles ?? [] as $role)
                                        <span class="rounded-full bg-brand-50 px-2 py-0.5 text-xs font-semibold text-brand-700" dir="ltr">{{ $role }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-3 text-zinc-600">{{ NewsletterSubscriber::SOURCES[$sub->source] ?? '—' }}</td>
                            <td class="px-4 py-3 text-xs whitespace-nowrap text-zinc-500" title="{{ local_time($sub->created_at)->format('Y-m-d H:i') }}">
                                {{ local_time($sub->created_at)->format('Y-m-d') }}
                                @if ($sub->unsubscribed_at)
                                    <span class="block text-red-600">لغى {{ local_time($sub->unsubscribed_at)->format('Y-m-d') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1">
                                    <form method="POST" action="{{ route('admin.subscribers.toggle', $sub) }}">
                                        @csrf @method('PATCH')
                                        <button class="btn-secondary btn-sm">{{ $sub->unsubscribed_at ? 'رجّع الاشتراك' : 'إلغاء الاشتراك' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.subscribers.destroy', $sub) }}" data-confirm="متأكد إنك عايز تمسح {{ $sub->email }} نهائيًا؟">
                                        @csrf @method('DELETE')
                                        <button class="rounded-md p-1.5 text-zinc-500 hover:bg-red-50 hover:text-red-600" title="مسح"><x-admin.icon name="trash" class="size-4" /></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-zinc-500">مفيش مشتركين هنا لسه.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($subscribers->hasPages())
        <div class="mt-4">{{ $subscribers->links() }}</div>
    @endif
@endsection
