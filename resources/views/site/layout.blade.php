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
<meta property="og:type" content="{{ $seo['ogType'] ?? 'website' }}">
@if (! empty($seo['published']))
<meta property="article:published_time" content="{{ $seo['published'] }}">
@endif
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
@php $fbVerify = trim((string) setting('seo.meta_domain_verification')); $pixel = app()->isLocal() ? null : \App\Support\MetaConversions::pixelId(); @endphp
@if (preg_match('/^[A-Za-z0-9]{10,64}$/', $fbVerify))
<meta name="facebook-domain-verification" content="{{ $fbVerify }}">
@endif
@if ($pixel)
{{-- Meta Pixel (admin: الإعدادات ← التتبع), never on a local dev server. app.js sends ViewContent, Lead and Contact with the event_id the server
     sends again through the Conversions API (App\Support\MetaConversions), so Meta counts each one once. --}}
<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init', @json($pixel));fbq('track', 'PageView');</script>
@endif
</head>
<body data-page="{{ $bodyPage }}">
@if ($pixel)
<noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id={{ $pixel }}&amp;ev=PageView&amp;noscript=1"></noscript>
@endif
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
