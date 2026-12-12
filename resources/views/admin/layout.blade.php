@php
    use App\Admin\Registry;
    $current = request()->route('resource');
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'لوحة التحكم') · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('assets/senior-mark.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="min-h-screen bg-zinc-100 font-sans text-zinc-900 antialiased">

<aside id="sidebar" class="fixed inset-y-0 start-0 z-40 flex w-72 translate-x-full flex-col bg-ink text-zinc-300 transition-transform lg:translate-x-0">
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-5">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            <img src="{{ asset('assets/senior-logo-white.png') }}" alt="{{ config('app.name') }}" class="h-8 w-auto">
        </a>
        <button type="button" class="rounded-md p-1 hover:bg-white/10 lg:hidden" data-sidebar-toggle aria-label="إغلاق القائمة">
            <x-admin.icon name="x" />
        </button>
    </div>

    <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5 text-sm">
        <div class="space-y-0.5">
            @php
                $top = [
                    ['route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'home', 'label' => 'الرئيسية'],
                    ['route' => 'admin.inbox.index', 'active' => request()->routeIs('admin.inbox.*'), 'icon' => 'inbox', 'label' => 'الطلبات', 'badge' => \App\Models\FormSubmission::where('status', 'new')->count()],
                    ['route' => 'admin.analytics.index', 'active' => request()->routeIs('admin.analytics.*'), 'icon' => 'chart', 'label' => 'إحصائيات الموقع'],
                    ['route' => 'admin.intro-videos', 'active' => request()->routeIs('admin.intro-videos'), 'icon' => 'play', 'label' => 'الفيديوهات التعريفية'],
                    ['route' => 'admin.subscribers.index', 'active' => request()->routeIs('admin.subscribers.*'), 'icon' => 'mail', 'label' => 'مشتركين النشرة'],
                    ['route' => 'admin.settings.edit', 'active' => request()->routeIs('admin.settings.*'), 'icon' => 'cog', 'label' => 'إعدادات الموقع'],
                ];
            @endphp
            @foreach ($top as $item)
                <a href="{{ route($item['route']) }}"
                   @class(['flex items-center gap-3 rounded-lg px-3 py-2 font-semibold transition', 'bg-brand-600 text-white' => $item['active'], 'hover:bg-white/5 hover:text-white' => ! $item['active']])>
                    <x-admin.icon :name="$item['icon']" class="size-5" />
                    {{ $item['label'] }}
                    @if (! empty($item['badge']))
                        <span @class(['ms-auto rounded-full px-2 py-0.5 text-xs font-bold', 'bg-white/20 text-white' => $item['active'], 'bg-brand-600 text-white' => ! $item['active']]) title="طلبات جديدة">{{ $item['badge'] }}</span>
                    @endif
                </a>
            @endforeach
        </div>

        @foreach (Registry::navigation() as $group => $resources)
            <div>
                <p class="mb-2 px-3 text-xs font-bold tracking-wide text-zinc-500">{{ $group }}</p>
                <div class="space-y-0.5">
                    @foreach ($resources as $res)
                        @php $active = $current === $res::$slug; @endphp
                        <a href="{{ route('admin.resources.index', $res::$slug) }}"
                           @class(['flex items-center gap-3 rounded-lg px-3 py-2 transition', 'bg-white/10 font-semibold text-white' => $active, 'hover:bg-white/5 hover:text-white' => ! $active])>
                            <x-admin.icon :name="$res::$icon" @class(['size-5', 'text-brand-500' => $active]) />
                            {{ $res::$label }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>
</aside>
<div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden" data-sidebar-toggle></div>

<div class="lg:ps-72">
    <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-zinc-200 bg-white/90 px-4 backdrop-blur sm:px-6">
        <button type="button" class="rounded-md p-1.5 text-zinc-600 hover:bg-zinc-100 lg:hidden" data-sidebar-toggle aria-label="فتح القائمة">
            <x-admin.icon name="menu" class="size-6" />
        </button>
        <h1 class="truncate text-base font-bold sm:text-lg">@yield('heading', 'لوحة التحكم')</h1>
        <div class="ms-auto flex items-center gap-2">
            <a href="{{ url('/') }}" target="_blank" class="btn-secondary btn-sm hidden sm:inline-flex">
                <x-admin.icon name="external" class="size-4" /> عرض الموقع
            </a>
            <span class="hidden text-sm text-zinc-500 md:inline">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="btn-secondary btn-sm" title="تسجيل الخروج">
                    <x-admin.icon name="logout" class="size-4" /> <span class="hidden sm:inline">خروج</span>
                </button>
            </form>
        </div>
    </header>

    <main class="mx-auto max-w-7xl p-4 sm:p-6">
        @if (session('status'))
            <div class="mb-5 flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                <x-admin.icon name="check" class="size-5" /> {{ session('status') }}
            </div>
        @endif
        @if (session('error'))
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-bold">في بيانات محتاجة تتظبط:</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach (array_slice($errors->all(), 0, 6) as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
