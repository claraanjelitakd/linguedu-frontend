<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'LinguEdu')</title>
    @include('partials.head')
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <style>
        .step { display: none; }
        .step.active { display: block; }
    </style>
</head>

<body class="le-body bg-white {{ request()->routeIs('home') ? 'has-sticky' : '' }}">
    <header id="siteHeader" class="sticky top-0 z-40 bg-white/85 backdrop-blur border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center gap-6">
            <a href="{{ route('home') }}" class="le-brand p-0">
                <span class="le-brand__logo"><i class="bi bi-translate"></i></span>
                <span class="le-brand__name">LinguEdu</span>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-sm font-semibold text-slate-600">
                <a href="{{ route('home') }}#bahasa" class="hover:text-brand-600">Bahasa</a>
                <a href="{{ route('home') }}#cara" class="hover:text-brand-600">Cara belajar</a>
                <a href="{{ route('home') }}#paket" class="hover:text-brand-600">Paket</a>
            </nav>

            <div class="ml-auto flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard.index') }}" class="le-btn le-btn--primary le-btn--sm">
                        <i class="bi bi-grid"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="hidden md:inline-flex le-btn le-btn--ghost le-btn--sm">Masuk</a>
                    <a href="{{ route('register.simulasi') }}" class="le-btn le-btn--primary le-btn--sm">Daftar</a>
                @endauth

                {{-- Menu untuk HP --}}
                <details class="site-menu md:hidden">
                    <summary class="le-icon-btn" aria-label="Menu"><i class="bi bi-list"></i></summary>
                    <nav aria-label="Menu utama">
                        <a href="{{ route('home') }}#bahasa">Bahasa</a>
                        <a href="{{ route('home') }}#cara">Cara belajar</a>
                        <a href="{{ route('home') }}#paket">Paket</a>
                        @guest
                            <a href="{{ route('login') }}">Masuk</a>
                        @endguest
                    </nav>
                </details>
            </div>
        </div>
    </header>
    <script>
        document.querySelector('.site-menu nav').addEventListener('click', e => { if (e.target.closest('a')) e.currentTarget.parentElement.open = false; });
    </script>

    @yield('content')

    <footer class="bg-navy-900 text-slate-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-12 grid gap-10 md:grid-cols-4">
            <div class="md:col-span-2">
                <div class="le-brand p-0">
                    <span class="le-brand__logo"><i class="bi bi-translate"></i></span>
                    <span class="le-brand__name" style="color:#fff">LinguEdu</span>
                </div>
                <p class="mt-4 text-sm text-slate-400 max-w-sm">
                    Platform belajar bahasa online dengan materi berjenjang, kuis otomatis, latihan telepon, dan sertifikat.
                </p>
            </div>
            <div>
                <p class="text-white font-bold text-sm mb-3">Program</p>
                <ul class="space-y-2 text-sm text-slate-400 list-none p-0 m-0">
                    <li>Bahasa Inggris</li>
                    <li>Bahasa Jepang</li>
                    <li>Bahasa Korea</li>
                </ul>
            </div>
            <div>
                <p class="text-white font-bold text-sm mb-3">Akun</p>
                <ul class="space-y-2 text-sm list-none p-0 m-0">
                    <li><a href="{{ route('login') }}" class="text-slate-400 hover:text-white">Masuk</a></li>
                    <li><a href="{{ route('register.simulasi') }}" class="text-slate-400 hover:text-white">Daftar</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <p class="max-w-7xl mx-auto px-4 sm:px-6 py-5 text-xs text-slate-500 m-0">
                © {{ date('Y') }} LinguEdu. All rights reserved.
            </p>
        </div>
    </footer>

    @include('partials.loader')
    @stack('scripts')
</body>

</html>
