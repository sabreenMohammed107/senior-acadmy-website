{{-- Share link of the DevOps diploma: Facebook / WhatsApp read these tags (they do not run JS), then the visitor goes on to the course page. --}}
@php
    $target = url('/courses').'#devops-diploma';
    $ogImage = $page?->og_image ? media_url($page->og_image) : null;
@endphp
<!doctype html>
<html lang="ar" dir="rtl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>{{ $page?->title }}</title>
<meta name="description" content="{{ $page?->meta_description }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ setting('general.site_name', 'Senior Academy') }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta property="og:title" content="{{ $page?->og_title ?: $page?->title }}">
<meta property="og:description" content="{{ $page?->og_description }}">
@if ($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
<meta name="twitter:card" content="summary_large_image">
<meta http-equiv="refresh" content="0; url={{ $target }}">
<link rel="canonical" href="{{ $target }}">
<script>location.replace(@json($target));</script>
</head>
<body style="font-family:Cairo,Tahoma,sans-serif;text-align:center;padding:40px">
<p>جاري فتح صفحة الدبلومة… <a href="{{ $target }}">اضغط هنا لو ما اتفتحتش</a></p>
</body></html>
