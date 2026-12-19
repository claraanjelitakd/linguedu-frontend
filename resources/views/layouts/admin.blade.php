<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel') - Admin LinguEdu</title>

    {{-- Bootstrap CSS (modal & komponen yang dipakai halaman admin) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    @include('partials.head')
</head>

@php
    $apiUser = session('api_user') ?? [];
    $adminName = $apiUser['name'] ?? ($apiUser['nama'] ?? null);
    $adminRole = $apiUser['role'] ?? null;
    $displayName = $adminRole === 'admin' ? $adminName ?? 'Admin' : auth()->user()->name ?? 'Admin';

    $adminNav = [
        ['label' => 'Ringkasan', 'items' => [
            ['route' => 'admin.dashboard', 'icon' => 'bi-grid-1x2', 'text' => 'Dashboard'],
            ['route' => 'admin.users', 'icon' => 'bi-people', 'text' => 'Users'],
        ]],
        ['label' => 'Katalog', 'items' => [
            ['route' => 'admin.paket', 'icon' => 'bi-box-seam', 'text' => 'Paket'],
            ['route' => 'admin.bahasa', 'icon' => 'bi-translate', 'text' => 'Bahasa'],
        ]],
        ['label' => 'Konten Belajar', 'items' => [
            ['route' => 'admin.materi', 'icon' => 'bi-collection-play', 'text' => 'Materi'],
            ['route' => 'admin.teori', 'icon' => 'bi-book', 'text' => 'Teori'],
            ['route' => 'admin.kuis', 'icon' => 'bi-patch-question', 'text' => 'Kuis'],
            ['route' => 'admin.sertifikasi', 'icon' => 'bi-award', 'text' => 'Sertifikasi'],
        ]],
    ];
@endphp

<body class="le-body">
    <div class="le-shell">

        {{-- SIDEBAR --}}
        <aside id="adminSidebar" class="le-sidebar le-sidebar--dark" aria-label="Navigasi admin">
            <a href="{{ route('admin.dashboard') }}" class="le-brand">
                <span class="le-brand__logo"><i class="bi bi-translate"></i></span>
                <span>
                    <span class="le-brand__name block">LinguEdu</span>
                    <span class="le-brand__tag">ADMIN PANEL</span>
                </span>
            </a>

            <nav class="le-nav overflow-y-auto">
                @foreach ($adminNav as $group)
                    <span class="le-nav__label">{{ $group['label'] }}</span>
                    @foreach ($group['items'] as $item)
                        <a href="{{ route($item['route']) }}"
                            class="le-nav__link {{ request()->routeIs($item['route']) ? 'is-active' : '' }}">
                            <i class="bi {{ $item['icon'] }}"></i> {{ $item['text'] }}
                        </a>
                    @endforeach
                @endforeach
            </nav>

            <div class="le-sidebar__foot">
                <div class="rounded-2xl p-4 mb-3" style="background: rgba(255,255,255,.06)">
                    <div class="flex items-center gap-3">
                        <img class="le-avatar" alt=""
                            src="https://ui-avatars.com/api/?name={{ urlencode($displayName) }}&background=4f46e5&color=ffffff&bold=true">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-white m-0 truncate">{{ $displayName }}</p>
                            <p class="text-xs m-0" style="color:#8b93c4">Administrator</p>
                        </div>
                    </div>
                </div>
                <a href="{{ route('logout.simulasi') }}" class="le-nav__link le-nav__link--danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </aside>
        <div id="adminOverlay" class="le-overlay"></div>

        <div class="le-main">
            {{-- TOP BAR --}}
            <header class="le-topbar">
                <button id="adminMenuBtn" type="button" class="le-icon-btn le-only-mobile" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="le-topbar__title">@yield('title', 'Admin Panel')</h1>
                <div class="le-topbar__spacer"></div>
                <span class="le-badge le-badge--brand le-only-desktop"><i class="bi bi-shield-lock-fill"></i> Admin</span>
                <div class="flex items-center gap-2">
                    <img class="le-avatar" alt=""
                        src="https://ui-avatars.com/api/?name={{ urlencode($displayName) }}&background=e0e7ff&color=4338ca&bold=true">
                    <span class="hidden md:inline text-sm font-bold text-slate-700">{{ $displayName }}</span>
                </div>
            </header>

            {{-- KONTEN HALAMAN ADMIN --}}
            <main class="le-content le-fade-in" style="padding-bottom: 40px;">
                @yield('content')
            </main>
        </div>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function() {
            const btn = document.getElementById('adminMenuBtn');
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');
            const set = (open) => {
                sidebar.classList.toggle('is-open', open);
                overlay.classList.toggle('is-open', open);
            };
            btn?.addEventListener('click', () => set(!sidebar.classList.contains('is-open')));
            overlay?.addEventListener('click', () => set(false));
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') set(false); });
        })();
    </script>

    @stack('scripts')
</body>

</html>
