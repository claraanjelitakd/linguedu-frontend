@extends('member.dashboard.main')

@section('title', 'Sertifikasi Pembelajaran')
@section('page_title', 'Ujian Sertifikasi')

@section('content')
    <div class="le-page-head">
        <div>
            <h1>Ujian Sertifikasi</h1>
            <p>Ujian ini hanya terbuka kalau kamu sudah menyelesaikan semua materi sampai Level 3.</p>
        </div>
    </div>

    @if (session('error'))
        <div class="le-alert le-alert--warning mb-6">
            <i class="bi bi-info-circle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @php $lvl = $userLevel ?? 1; @endphp

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            @if ($lvl < 4)
                {{-- MASIH TERKUNCI --}}
                <div class="le-card le-card__body text-center py-10">
                    <span class="le-stat__icon le-tint-brand mx-auto" style="width:72px;height:72px;font-size:32px;border-radius:22px"><i class="bi bi-lock-fill"></i></span>
                    <h2 class="text-xl font-extrabold mt-5 mb-2">Masih Terkunci</h2>
                    <p class="text-slate-500 max-w-md mx-auto mb-0">
                        Kamu baru mencapai Level {{ $lvl }}.
                        Selesaikan dulu semua materi & kuis sampai Level 3, lalu tekan tombol
                        "Tandai Level 3 Selesai & Buka Sertifikasi" di halaman Materi.
                    </p>
                    <a href="{{ route('dashboard.materi') }}" class="le-btn le-btn--soft mt-6">
                        <i class="bi bi-journal-bookmark"></i> Ke Halaman Materi
                    </a>
                </div>
            @else
                {{-- SUDAH TERBUKA --}}
                <div class="le-hero text-center py-10">
                    <div class="relative z-10">
                        <span class="le-stat__icon mx-auto" style="width:72px;height:72px;font-size:32px;border-radius:22px;background:rgba(255,255,255,.18);color:#fff"><i class="bi bi-mortarboard-fill"></i></span>
                        <h2 class="text-2xl font-extrabold mt-5 mb-2">Selamat! Sertifikasi Terbuka 🎉</h2>
                        <p class="text-white/80 max-w-md mx-auto mb-6">
                            Kamu sudah menyelesaikan semua level.
                            Klik tombol di bawah untuk memulai ujian sertifikasi.
                        </p>
                        <a href="{{ route('dashboard.sertifikasi.ujian') }}" class="le-btn le-btn--white le-btn--lg">
                            Mulai Ujian Sertifikasi <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            @endif
        </div>

        {{-- PROGRESS LEVEL --}}
        <div class="le-card le-card__body">
            <p class="le-eyebrow m-0 mb-4">Syarat Ujian</p>
            <ol class="space-y-3 list-none p-0 m-0">
                @foreach ([1 => 'Selesaikan Level 1', 2 => 'Selesaikan Level 2', 3 => 'Selesaikan Level 3'] as $n => $label)
                    @php $done = $lvl > $n; @endphp
                    <li class="flex items-center gap-3">
                        <span class="le-stat__icon {{ $done ? 'le-tint-green' : 'le-tint-brand' }}" style="width:36px;height:36px;font-size:16px">
                            <i class="bi {{ $done ? 'bi-check-lg' : 'bi-' . $n . '-circle' }}"></i>
                        </span>
                        <span class="text-sm font-semibold {{ $done ? 'text-slate-900' : 'text-slate-500' }}">{{ $label }}</span>
                    </li>
                @endforeach
                <li class="flex items-center gap-3">
                    <span class="le-stat__icon {{ $lvl >= 4 ? 'le-tint-amber' : 'le-tint-brand' }}" style="width:36px;height:36px;font-size:16px">
                        <i class="bi bi-trophy-fill"></i>
                    </span>
                    <span class="text-sm font-semibold text-slate-500">Lulus ujian (nilai ≥ 70)</span>
                </li>
            </ol>
            <a href="{{ route('dashboard.sertifikasi.sertifikat') }}" class="le-btn le-btn--ghost le-btn--block mt-5">
                <i class="bi bi-award"></i> Lihat Sertifikat Saya
            </a>
        </div>
    </div>
@endsection
