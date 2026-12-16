{{-- What the last line of a WhatsApp message from the site means: app.js ends the ready message with one line per source (LeadSource::WHATSAPP_LINES). --}}
@php use App\Support\LeadSource; @endphp
<section class="card">
    <div class="border-b border-zinc-100 px-5 py-4">
        <h2 class="font-bold">رسالة الواتساب جاية منين؟</h2>
        <p class="mt-1 text-xs text-zinc-500">الرسايل اللي بتتبعت من زراير الواتساب على الموقع بتخلص بجملة من دول، بتقولك العميل جالك منين.</p>
    </div>
    <ul class="divide-y divide-zinc-100 text-sm">
        @foreach (LeadSource::WHATSAPP_LINES as $group => $line)
            <li class="flex flex-wrap items-center justify-between gap-2 px-5 py-2.5">
                <span class="font-semibold text-zinc-800">«{{ $line }}»</span>
                <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap {{ LeadSource::badge($group) }}">{{ LeadSource::label($group) }}</span>
            </li>
        @endforeach
        <li class="flex flex-wrap items-center justify-between gap-2 px-5 py-2.5">
            <span class="text-zinc-500">من غير أي جملة</span>
            <span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap {{ LeadSource::badge('direct') }}">{{ LeadSource::label('direct') }}</span>
        </li>
    </ul>
    <p class="border-t border-zinc-100 px-5 py-3 text-xs text-zinc-500">اللي ضغط على إعلان بيفضل محسوب عليه 30 يوم. والعميل ممكن يمسح الجملة قبل ما يبعت، ورسايل الرقم المباشر أو صفحة فيسبوك مش بيبقى فيها جملة.</p>
</section>
