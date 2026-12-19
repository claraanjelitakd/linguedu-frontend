<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Login')</title>
    @include('partials.head')
</head>

<body class="le-body">
    <div class="min-h-screen grid lg:grid-cols-2">

        {{-- Brand panel (desktop) --}}
        <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden p-12 text-white"
            style="background: radial-gradient(120% 120% at 100% 0%, #8b5cf6 0%, transparent 55%), linear-gradient(150deg, #312e81 0%, #4338ca 45%, #4f46e5 100%);">
            <a href="{{ route('home') }}" class="le-brand p-0">
                <span class="le-brand__logo" style="background:#fff;color:#4f46e5"><i class="bi bi-translate"></i></span>
                <span class="le-brand__name" style="color:#fff">LinguEdu</span>
            </a>

            <div class="relative z-10 max-w-md">
                <h2 class="text-4xl font-extrabold leading-tight" style="color:#fff">@yield('panel_title', 'Belajar bahasa dunia, kapan saja dan di mana saja.')</h2>
                <p class="mt-4 text-white/80">@yield('panel_text', 'Materi berjenjang, kuis otomatis, laporan progres, dan sertifikat resmi dalam satu aplikasi.')</p>

                <div class="mt-10 grid grid-cols-3 gap-3">
                    <div class="rounded-2xl bg-white/10 ring-1 ring-white/15 p-4">
                        <p class="text-2xl font-extrabold m-0">3</p>
                        <p class="text-xs text-white/70 m-0">Bahasa</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 ring-1 ring-white/15 p-4">
                        <p class="text-2xl font-extrabold m-0">3</p>
                        <p class="text-xs text-white/70 m-0">Level belajar</p>
                    </div>
                    <div class="rounded-2xl bg-white/10 ring-1 ring-white/15 p-4">
                        <p class="text-2xl font-extrabold m-0"><i class="bi bi-patch-check-fill"></i></p>
                        <p class="text-xs text-white/70 m-0">Sertifikat</p>
                    </div>
                </div>
            </div>

            <p class="relative z-10 text-xs text-white/60 m-0">© {{ date('Y') }} LinguEdu</p>
            <div class="absolute -right-24 -bottom-24 w-96 h-96 rounded-full bg-white/5"></div>
            <div class="absolute right-24 top-40 w-40 h-40 rounded-full bg-white/5"></div>
        </aside>

        {{-- Form panel --}}
        <main class="flex flex-col min-h-screen">
            <div class="lg:hidden px-5 pt-6">
                <a href="{{ route('home') }}" class="le-brand p-0">
                    <span class="le-brand__logo"><i class="bi bi-translate"></i></span>
                    <span class="le-brand__name">LinguEdu</span>
                </a>
            </div>
            <div class="flex-1 flex items-center justify-center px-5 py-10">
                <div class="w-full max-w-md le-fade-in">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    @include('partials.loader')
    @stack('scripts')
</body>

</html>
