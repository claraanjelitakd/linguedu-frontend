@extends('member.dashboard.main')
@section('title', 'Dashboard - LinguEdu')
@section('page_title', 'Dashboard')

@section('content')
    @php
        // fallback kalau route belum kirim variabel
        $user = $user ?? Auth::user();
        $courseName = $courseName ?? null;
        $packageName = $packageName ?? null;
        $languageName = $languageName ?? null;
        $progress = $progress ?? 0;
        $levelLabel = $levelLabel ?? 'Level 1: Beginner';
        $firstName = explode(' ', trim($user->name))[0];
    @endphp

    <div class="grid gap-5 lg:grid-cols-3">

        {{-- HERO / WELCOME --}}
        <section class="le-hero lg:col-span-2">
            <div class="relative z-10">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-sm text-white/80 m-0">Selamat datang kembali,</p>
                        <h2 class="text-2xl md:text-3xl font-extrabold mt-1 mb-0">Halo, {{ $user->name }}! 👋</h2>
                        <p class="text-white/80 mt-2 mb-0 text-sm md:text-base">Siap melanjutkan petualangan belajarmu hari ini?</p>
                    </div>
                    <span class="le-badge le-badge--glass">
                        <i class="bi bi-star-fill text-amber-300"></i> {{ ucfirst($user->role ?? 'member') }}
                    </span>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <p class="text-xs uppercase tracking-wider text-white/70 m-0">Kursus Aktif</p>
                        @if ($courseName)
                            <p class="font-bold text-lg mt-1 mb-0">{{ $courseName }}</p>
                            <p class="text-xs text-white/75 mt-1 mb-0">Bahasa: {{ $languageName }} • Paket: {{ $packageName }}</p>
                        @else
                            <p class="font-bold text-lg mt-1 mb-0">Belum ada kursus</p>
                            <p class="text-xs text-white/75 mt-1 mb-0">Kursusmu akan muncul setelah pendaftaran diverifikasi.</p>
                        @endif
                    </div>
                    <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/15">
                        <div class="flex items-center justify-between">
                            <p class="text-xs uppercase tracking-wider text-white/70 m-0">Progres Kursus</p>
                            <span class="font-extrabold">{{ $progress }}%</span>
                        </div>
                        <div class="le-progress le-progress--light mt-3"><span style="width: {{ $progress }}%"></span></div>
                        <p class="text-xs text-white/75 mt-3 mb-0">
                            <i class="bi bi-lightning-charge-fill text-amber-300"></i> Status level: <strong class="text-white">{{ $levelLabel }}</strong>
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('dashboard.materi') }}" class="le-btn le-btn--white">
                        <i class="bi bi-play-circle-fill"></i> Lanjutkan Belajar
                    </a>
                    <a href="{{ route('dashboard.laporan') }}" class="le-btn" style="background: rgba(255,255,255,.14); color: #fff;">
                        Lihat Progress <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>

        {{-- PROGRESS RING --}}
        <section class="le-card le-card__body flex flex-col items-center justify-center text-center">
            <p class="le-eyebrow m-0">Progres Belajar</p>
            @php
                $r = 52;
                $circ = 2 * M_PI * $r;
                $offset = $circ * (1 - max(0, min(100, $progress)) / 100);
            @endphp
            <div class="relative my-4" style="width: 140px; height: 140px;">
                <svg viewBox="0 0 120 120" class="w-full h-full -rotate-90">
                    <circle cx="60" cy="60" r="{{ $r }}" fill="none" stroke="#eef0f6" stroke-width="12" />
                    <circle cx="60" cy="60" r="{{ $r }}" fill="none" stroke="url(#ringGrad)" stroke-width="12"
                        stroke-linecap="round" stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $offset }}" />
                    <defs>
                        <linearGradient id="ringGrad" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="#6366f1" />
                            <stop offset="100%" stop-color="#8b5cf6" />
                        </linearGradient>
                    </defs>
                </svg>
                <div class="absolute inset-0 grid place-items-center">
                    <div>
                        <p class="text-3xl font-extrabold text-slate-900 m-0">{{ $progress }}%</p>
                        <p class="text-xs text-slate-500 m-0">selesai</p>
                    </div>
                </div>
            </div>
            <p class="text-sm text-slate-500 m-0">
                {{ $progress >= 100 ? 'Luar biasa! Semua materi sudah selesai.' : 'Selesaikan materi & kuis untuk menaikkan progresmu.' }}
            </p>
        </section>
    </div>

    {{-- QUICK ACTIONS --}}
    <section class="mt-6">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-extrabold m-0">Akses Cepat</h3>
        </div>
        <div class="grid grid-cols-4 gap-3">
            <a href="{{ route('dashboard.materi') }}" class="le-tile">
                <span class="le-stat__icon le-tint-brand"><i class="bi bi-journal-richtext"></i></span> Materi
            </a>
            <a href="{{ route('dashboard.laporan') }}" class="le-tile">
                <span class="le-stat__icon le-tint-green"><i class="bi bi-graph-up-arrow"></i></span> Progress
            </a>
            <a href="{{ route('dashboard.sertifikasi') }}" class="le-tile">
                <span class="le-stat__icon le-tint-amber"><i class="bi bi-trophy-fill"></i></span> Ujian
            </a>
            <a href="{{ route('dashboard.sertifikasi.sertifikat') }}" class="le-tile">
                <span class="le-stat__icon le-tint-violet"><i class="bi bi-award-fill"></i></span> Sertifikat
            </a>
        </div>
    </section>

    {{-- TELEPON KIKO --}}
    <section class="call-hero mt-6 mb-0">
        @include('partials.mascot', ['headset' => true])
        <div>
            <h2 class="text-xl">Kiko mau ngobrol!</h2>
            <p class="text-sm">Latihan percakapan lewat telepon, sekitar dua menit.</p>
            <a href="{{ route('dashboard.telepon') }}" class="le-btn le-btn--white le-btn--sm mt-3"><i class="bi bi-telephone-fill"></i> Telepon Kiko</a>
        </div>
    </section>

    {{-- FEATURE CARDS --}}
    <section class="mt-6 hidden md:grid gap-5 md:grid-cols-3">
        <div class="le-card le-card--hover le-card__body flex flex-col">
            <span class="le-stat__icon le-tint-brand"><i class="bi bi-journal-richtext"></i></span>
            <h4 class="text-lg font-extrabold mt-4 mb-1">Materi Belajar</h4>
            <p class="text-sm text-slate-500 m-0 flex-1">Akses modul interaktif & video pembelajaran.</p>
            <a href="{{ route('dashboard.materi') }}" class="le-btn le-btn--soft mt-5">
                Mulai Belajar <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="le-card le-card--hover le-card__body flex flex-col">
            <span class="le-stat__icon le-tint-green"><i class="bi bi-graph-up-arrow"></i></span>
            <h4 class="text-lg font-extrabold mt-4 mb-1">Laporan Progress</h4>
            <p class="text-sm text-slate-500 m-0 flex-1">Pantau statistik & perkembangan hasil kuis.</p>
            <a href="{{ route('dashboard.laporan') }}" class="le-btn mt-5" style="background:#dcfce7;color:#15803d;">
                Lihat Statistik <i class="bi bi-arrow-right"></i>
            </a>
        </div>

        <div class="le-card le-card--hover le-card__body flex flex-col">
            <span class="le-stat__icon le-tint-amber"><i class="bi bi-trophy-fill"></i></span>
            <h4 class="text-lg font-extrabold mt-4 mb-1">Ujian Sertifikasi</h4>
            <p class="text-sm text-slate-500 m-0 flex-1">Tantang dirimu dan raih sertifikat resmi.</p>
            <a href="{{ route('dashboard.sertifikasi') }}" class="le-btn le-btn--warning-soft mt-5">
                Ambil Ujian <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </section>

    {{-- LEARNING PATH --}}
    <section class="le-card le-card__body mt-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="text-base font-extrabold m-0">Jalur Belajarmu</h3>
                <p class="text-sm text-slate-500 m-0">Selesaikan tiap level untuk membuka ujian sertifikasi.</p>
            </div>
        </div>
        <ol class="grid gap-3 sm:grid-cols-4 list-none p-0 m-0">
            @foreach ([['Level 1', 'Beginner', 'bi-1-circle-fill'], ['Level 2', 'Elementary', 'bi-2-circle-fill'], ['Level 3', 'Intermediate', 'bi-3-circle-fill'], ['Sertifikasi', 'Ujian akhir', 'bi-patch-check-fill']] as $i => $step)
                <li class="flex items-center gap-3 rounded-xl border border-slate-200/80 p-3 bg-slate-50/60">
                    <i class="bi {{ $step[2] }} text-2xl text-brand-500"></i>
                    <div>
                        <p class="text-sm font-bold text-slate-800 m-0">{{ $step[0] }}</p>
                        <p class="text-xs text-slate-500 m-0">{{ $step[1] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>
@endsection
