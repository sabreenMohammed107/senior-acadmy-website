{{-- Public site layout: SEO meta from the pages table; header, footer and page widgets are drawn by app.js from window.SITE / SD / PROOF. --}}
@php
    // $seo (optional, from the controller) overrides the pages row: a course's own page, noindex, JSON-LD (App\Support\Seo)
    $seo ??= [];
    $siteName = setting('general.site_name', 'Senior Academy');
    $title = $seo['title'] ?? ($page?->title ?: $siteName);
    $description = $seo['description'] ?? $page?->meta_description;
    $canonical = $seo['canonical'] ?? url()->current();
    $ogImage = $seo['image'] ?? ($page?->og_image ? media_url($page->og_image) : null);
    $ogTitle = $seo['ogTitle'] ?? ($page?->og_title ?: $title);
    $ogDescription = $seo['ogDescription'] ?? ($page?->og_description ?: $description);
@endphp
<!doctype html>
<html lang="ar" dir="rtl" data-mode="light"><head><meta charset="utf-8"><meta name="csrf-token" content="{{ csrf_token() }}">
{{-- Light is the default; a visitor's own choice (the header button) is applied here, before anything is drawn, so pages do not flash dark. --}}
<script>try { var m = localStorage.getItem('senior-theme'); if (m === 'dark' || m === 'light') document.documentElement.dataset.mode = m; if (sessionStorage.getItem('senior-seen')) document.documentElement.classList.add('boot-fast'); } catch (e) {}</script>
<noscript><style>.loader{display:none}</style></noscript>
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>{{ $title }}</title>
@if ($description)
<meta name="description" content="{{ $description }}">
@endif
@if (! empty($seo['noindex']))
<meta name="robots" content="noindex, follow">
@endif
<link rel="canonical" href="{{ $canonical }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:title" content="{{ $ogTitle }}">
@if ($ogDescription)<meta property="og:description" content="{{ $ogDescription }}">@endif
@if ($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
<meta property="og:locale" content="{{ $page?->og_locale ?: 'ar_EG' }}">
<meta name="twitter:card" content="{{ $ogImage ? 'summary_large_image' : 'summary' }}">
@foreach ($seo['schema'] ?? [] as $id => $ld)
<script type="application/ld+json" id="{{ $id }}">{!! json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endforeach
<link rel="icon" href="{{ media_url(setting('general.mark', 'assets/senior-mark.png')) }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
@stack('head')
@php $ga4 = (string) setting('seo.ga4_id'); @endphp
@if (preg_match('/^G-[A-Z0-9]{4,20}$/', $ga4) && ! app()->isLocal())
{{-- Google Analytics 4 (admin: الإعدادات ← التتبع); app.js sends its click and form events here through gtag; never on a local dev server, so testing there stays out of the reports --}}
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4 }}"></script>
<script>window.dataLayer = window.dataLayer || []; function gtag(){dataLayer.push(arguments);} gtag('js', new Date()); gtag('config', @json($ga4));</script>
@endif
</head>
<body data-page="{{ $bodyPage }}">
@include('site.partials.loader')
@yield('content')
<script>
window.SITE = {!! $site !!};
window.SD = {!! $sd !!};
window.PROOF = {!! $proof !!};
@isset($pageData)
window.PAGE = {!! $pageData !!};
@endisset
</script>
<script src="{{ asset('assets/js/app.js') }}?v={{ filemtime(public_path('assets/js/app.js')) }}"></script>
@stack('scripts')
</body>
</html>
