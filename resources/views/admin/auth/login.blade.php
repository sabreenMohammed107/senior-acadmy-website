<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>تسجيل الدخول · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('assets/senior-mark.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-ink bg-[radial-gradient(ellipse_at_top,rgba(165,0,0,.35),transparent_60%)] p-4 font-sans antialiased">
    <div class="w-full max-w-sm">
        <img src="{{ asset('assets/senior-logo-white.png') }}" alt="{{ config('app.name') }}" class="mx-auto mb-8 h-12 w-auto">

        <form method="POST" action="{{ route('admin.login.store') }}" class="card space-y-5 p-6 sm:p-8">
            @csrf
            <div>
                <h1 class="text-xl font-extrabold">لوحة التحكم</h1>
                <p class="mt-1 text-sm text-zinc-500">سجّل دخولك عشان تدير محتوى الموقع.</p>
            </div>

            @if (session('error'))
                <div class="rounded-lg bg-red-50 px-3 py-2 text-sm font-semibold text-red-700">{{ session('error') }}</div>
            @endif

            <div>
                <label for="email" class="form-label">البريد الإلكتروني</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" dir="ltr"
                       class="form-input" @error('email') aria-invalid="true" @enderror>
                @error('email') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="password" class="form-label">كلمة السر</label>
                <input id="password" name="password" type="password" required autocomplete="current-password" dir="ltr" class="form-input">
                @error('password') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-zinc-600">
                <input type="checkbox" name="remember" value="1" class="size-4 rounded border-zinc-300 accent-brand-600">
                افتكرني
            </label>

            <button class="btn-primary w-full py-2.5">دخول</button>
        </form>
    </div>
</body>
</html>
