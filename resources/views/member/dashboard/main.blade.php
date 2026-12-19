<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'LinguEdu Dashboard')</title>
    @include('partials.head')
    @yield('style')
</head>

@php
    $userName = Auth::check() ? Auth::user()->name : 'Tamu';
    $userRole = Auth::check() ? ucfirst(Auth::user()->role ?? 'member') : 'Tamu';
    $avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($userName) . '&background=e0e7ff&color=4338ca&bold=true';

    $memberNav = [
        ['route' => 'dashboard.index', 'icon' => 'bi-house-door', 'iconActive' => 'bi-house-door-fill', 'label' => 'Beranda', 'long' => 'Dashboard', 'match' => ['dashboard.index']],
        ['route' => 'dashboard.materi', 'icon' => 'bi-journal-bookmark', 'iconActive' => 'bi-journal-bookmark-fill', 'label' => 'Materi', 'long' => 'Materi Belajar', 'match' => ['dashboard.materi', 'member.teori', 'member.video', 'member.kuis.show']],
        ['route' => 'dashboard.telepon', 'icon' => 'bi-telephone', 'iconActive' => 'bi-telephone-fill', 'label' => 'Telepon', 'long' => 'Telepon Kiko', 'match' => ['dashboard.telepon'], 'sidebarOnly' => true],
        ['route' => 'dashboard.laporan', 'icon' => 'bi-bar-chart-line', 'iconActive' => 'bi-bar-chart-line-fill', 'label' => 'Progress', 'long' => 'Laporan Progress', 'match' => ['dashboard.laporan']],
        ['route' => 'dashboard.sertifikasi', 'icon' => 'bi-patch-check', 'iconActive' => 'bi-patch-check-fill', 'label' => 'Sertifikasi', 'long' => 'Ujian Sertifikasi', 'match' => ['dashboard.sertifikasi', 'dashboard.sertifikasi.*']],
        ['route' => 'dashboard.profile', 'icon' => 'bi-person', 'iconActive' => 'bi-person-fill', 'label' => 'Profil', 'long' => 'Profil Saya', 'match' => ['dashboard.profile', 'profile.edit']],
    ];
@endphp

<body class="le-body">
    <div class="le-shell">

        {{-- SIDEBAR (desktop; slides in on phones) --}}
        <aside id="sidebar" class="le-sidebar" aria-label="Navigasi utama">
            <a href="{{ route('dashboard.index') }}" class="le-brand">
                <span class="le-brand__logo"><i class="bi bi-translate"></i></span>
                <span>
                    <span class="le-brand__name block">LinguEdu</span>
                    <span class="le-brand__tag">LEARNING PLATFORM</span>
                </span>
            </a>

            <nav class="le-nav">
                <span class="le-nav__label">Menu</span>
                @foreach ($memberNav as $item)
                    @php $active = request()->routeIs(...$item['match']); @endphp
                    <a href="{{ route($item['route']) }}" class="le-nav__link {{ $active ? 'is-active' : '' }}">
                        <i class="bi {{ $active ? $item['iconActive'] : $item['icon'] }}"></i> {{ $item['long'] }}
                    </a>
                @endforeach
            </nav>

            <div class="le-sidebar__foot">
                <div class="le-sidebar__promo">
                    <p class="text-sm font-bold">Konsisten itu kunci 🔥</p>
                    <p class="text-xs opacity-80 mt-1">Selesaikan satu materi hari ini untuk menjaga progresmu.</p>
                    <a href="{{ route('dashboard.materi') }}" class="le-btn le-btn--white le-btn--sm mt-3">Lanjut belajar</a>
                </div>
                <a href="{{ route('logout.simulasi') }}" class="le-nav__link le-nav__link--danger">
                    <i class="bi bi-box-arrow-right"></i> Keluar
                </a>
            </div>
        </aside>
        <div id="sidebarOverlay" class="le-overlay"></div>

        <div class="le-main">
            {{-- TOP BAR --}}
            <header class="le-topbar">
                <button id="menuBtn" type="button" class="le-icon-btn le-only-mobile" aria-label="Buka menu">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="le-topbar__title">@yield('page_title', 'LinguEdu')</h1>
                <div class="le-topbar__spacer"></div>

                <a href="{{ route('dashboard.materi') }}" class="le-icon-btn le-only-desktop" title="Materi">
                    <i class="bi bi-search"></i>
                </a>

                <div class="le-user">
                    <button id="profileBtn" type="button" class="le-user__btn" aria-haspopup="menu">
                        <img src="{{ $avatarUrl }}" alt="">
                        <span class="le-user__meta le-only-desktop">
                            <span class="le-user__name block">{{ $userName }}</span>
                            <span class="le-user__role">{{ $userRole }}</span>
                        </span>
                        <i class="bi bi-chevron-down text-xs text-slate-400 le-only-desktop"></i>
                    </button>

                    <div id="profileMenu" class="le-menu hidden" role="menu">
                        <div class="px-3 py-2 border-b border-slate-100 mb-1">
                            <p class="text-sm font-bold text-slate-900 m-0">{{ $userName }}</p>
                            <p class="text-xs text-slate-500 m-0">{{ Auth::user()->email ?? '' }}</p>
                        </div>
                        <a href="{{ route('dashboard.profile') }}"><i class="bi bi-person"></i> Profil Saya</a>
                        <a href="{{ route('profile.edit') }}"><i class="bi bi-pencil-square"></i> Edit Profil</a>
                        <a href="{{ route('logout.simulasi') }}" class="is-danger"><i class="bi bi-box-arrow-right"></i> Keluar</a>
                    </div>
                </div>
            </header>

            <main class="le-content le-fade-in">
                @yield('content')
            </main>

            <footer class="le-only-desktop text-center text-xs text-slate-400 pb-6">
                © {{ date('Y') }} <span class="font-semibold text-brand-600">LinguEdu</span> · Belajar bahasa, raih sertifikat.
            </footer>
        </div>

        {{-- BOTTOM NAV (phones & tablets) --}}
        <nav class="le-bottomnav" aria-label="Navigasi bawah">
            @foreach ($memberNav as $item)
                @continue($item['sidebarOnly'] ?? false)
                @php $active = request()->routeIs(...$item['match']); @endphp
                <a href="{{ route($item['route']) }}" class="{{ $active ? 'is-active' : '' }}">
                    <i class="bi {{ $active ? $item['iconActive'] : $item['icon'] }}"></i>
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>

    <script>
        (function() {
            const menuBtn = document.getElementById("menuBtn");
            const sidebar = document.getElementById("sidebar");
            const overlay = document.getElementById("sidebarOverlay");
            const profileBtn = document.getElementById("profileBtn");
            const profileMenu = document.getElementById("profileMenu");

            function setSidebar(open) {
                sidebar?.classList.toggle("is-open", open);
                overlay?.classList.toggle("is-open", open);
            }

            menuBtn?.addEventListener("click", () => setSidebar(!sidebar.classList.contains("is-open")));
            overlay?.addEventListener("click", () => setSidebar(false));

            profileBtn?.addEventListener("click", () => {
                profileMenu.classList.toggle("hidden");
            });

            document.addEventListener("click", (e) => {
                if (profileBtn && profileMenu) {
                    if (!profileBtn.contains(e.target) && !profileMenu.contains(e.target)) {
                        profileMenu.classList.add("hidden");
                    }
                }
            });

            document.addEventListener("keydown", (e) => {
                if (e.key === "Escape") {
                    setSidebar(false);
                    profileMenu?.classList.add("hidden");
                }
            });
        })();
    </script>
    @include('partials.loader')
    @stack('scripts')
</body>

</html>
