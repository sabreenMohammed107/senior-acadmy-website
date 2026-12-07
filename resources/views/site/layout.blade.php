{{-- Public site layout: SEO meta from the pages table; header, footer and page widgets are drawn by app.js from window.SITE / SD / PROOF. --}}
@php
    $title = $page?->title ?: setting('general.site_name', 'Senior Academy');
    $ogImage = $page?->og_image ? media_url($page->og_image) : null;
@endphp
<!doctype html>
<html lang="ar" dir="rtl" data-mode="light"><head><meta charset="utf-8"><meta name="csrf-token" content="{{ csrf_token() }}">
{{-- Light is the default; a visitor's own choice (the header button) is applied here, before anything is drawn, so pages do not flash dark. --}}
<script>try { var m = localStorage.getItem('senior-theme'); if (m === 'dark' || m === 'light') document.documentElement.dataset.mode = m; if (sessionStorage.getItem('senior-seen')) document.documentElement.classList.add('boot-fast'); } catch (e) {}</script>
<noscript><style>.loader{display:none}</style></noscript>
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>{{ $title }}</title>
@if ($page?->meta_description)
<meta name="description" content="{{ $page->meta_description }}">
@endif
@if ($page?->og_title || $page?->og_description || $ogImage)
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ setting('general.site_name', 'Senior Academy') }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="{{ $page->og_title ?: $title }}">
@if ($page->og_description)<meta property="og:description" content="{{ $page->og_description }}">@endif
@if ($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
@if ($page->og_locale)<meta property="og:locale" content="{{ $page->og_locale }}">@endif
@if ($ogImage)<meta name="twitter:card" content="summary_large_image">@endif
@endif
<link rel="canonical" href="{{ url()->current() }}">
<link rel="icon" href="{{ media_url(setting('general.mark', 'assets/senior-mark.png')) }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
@stack('head')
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
