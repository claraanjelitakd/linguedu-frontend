@extends('member.dashboard.main')
@section('title', 'Laporan Progres - LinguEdu')
@section('page_title', 'Laporan Progress')

@section('content')
    @php
        $total = $summary['total'] ?? 0;
        $completed = $summary['completed'] ?? 0;
        $avgScore = $summary['avg_score'] ?? 0;
        $percent = $total ? round(($completed / $total) * 100) : 0;
    @endphp

    <div class="le-page-head">
        <div>
            <h1>Laporan Progres Belajar</h1>
            <p>Pantau level, kuis yang sudah lulus, dan rata-rata nilaimu.</p>
        </div>
        <a href="{{ route('dashboard.materi') }}" class="le-btn le-btn--primary"><i class="bi bi-play-fill"></i> Lanjut Belajar</a>
    </div>

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-2 gap-3 md:gap-4 xl:grid-cols-4">
        <div class="le-card le-stat">
            <span class="le-stat__icon le-tint-brand"><i class="bi bi-bar-chart-steps"></i></span>
            <div>
                <p class="le-stat__label">Level Saat Ini</p>
                <p class="le-stat__value">Level {{ $userLevel ?? 1 }}</p>
                <p class="text-xs text-slate-500 m-0">{{ $levelLabel ?? 'Beginner' }}</p>
            </div>
        </div>
        <div class="le-card le-stat">
            <span class="le-stat__icon le-tint-green"><i class="bi bi-check2-circle"></i></span>
            <div>
                <p class="le-stat__label">Kuis Lulus</p>
                <p class="le-stat__value">{{ $completed }} <span class="text-base text-slate-400 font-bold">/ {{ $total }}</span></p>
                <p class="text-xs text-slate-500 m-0">dari semua percobaan</p>
            </div>
        </div>
        <div class="le-card le-stat">
            <span class="le-stat__icon le-tint-amber"><i class="bi bi-star-fill"></i></span>
            <div>
                <p class="le-stat__label">Rata-rata Nilai</p>
                <p class="le-stat__value">{{ $avgScore }} <span class="text-base text-slate-400 font-bold">/ 100</span></p>
                <p class="text-xs text-slate-500 m-0">nilai lulus 60</p>
            </div>
        </div>
        <div class="le-card le-stat">
            <span class="le-stat__icon le-tint-violet"><i class="bi bi-pie-chart-fill"></i></span>
            <div class="flex-1">
                <p class="le-stat__label">Tingkat Lulus</p>
                <p class="le-stat__value">{{ $percent }}%</p>
                <div class="le-progress mt-1"><span style="width: {{ $percent }}%;"></span></div>
            </div>
        </div>
    </div>

    <div class="le-card mt-6">
        <div class="le-card__head">
            <div>
                <h2 class="le-card__title">Riwayat Kuis Kamu</h2>
                <p class="le-card__sub">Terus lanjutkan belajar untuk naik ke level berikutnya!</p>
            </div>
        </div>

        {{-- Tabel (tablet & desktop) --}}
        <div class="le-table-wrap mt-4 hidden sm:block">
            <table class="le-table">
                <thead>
                    <tr>
                        <th>Materi</th>
                        <th>Status</th>
                        <th>Nilai Kuis</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($hasil as $row)
                        @php
                            // Karena dari API, bentuknya array
                            $materiJudul = $row['kuis']['materi']['judul'] ?? '-';
                            $status = $row['desc'] ?? '-';
                            $skor = $row['skor'] ?? 0;
                            $tanggalRaw = $row['tanggal'] ?? null;
                            $tanggal = $tanggalRaw ? \Carbon\Carbon::parse($tanggalRaw)->translatedFormat('d M Y') : '-';
                        @endphp
                        <tr>
                            <td class="font-semibold text-slate-800">{{ $materiJudul }}</td>
                            <td>
                                @if ($status === 'Lulus')
                                    <span class="le-badge le-badge--success"><i class="bi bi-check-circle-fill"></i> Lulus</span>
                                @elseif ($status === 'Tidak lulus')
                                    <span class="le-badge le-badge--danger"><i class="bi bi-x-circle-fill"></i> Tidak lulus</span>
                                @else
                                    <span class="le-badge">{{ $status }}</span>
                                @endif
                            </td>
                            <td><strong class="text-slate-900">{{ $skor }}</strong> / 100</td>
                            <td>{{ $tanggal }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="le-empty">Belum ada hasil kuis yang tersimpan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar kartu (HP) --}}
        <div class="sm:hidden p-4 space-y-3">
            @forelse ($hasil as $row)
                @php
                    $materiJudul = $row['kuis']['materi']['judul'] ?? '-';
                    $status = $row['desc'] ?? '-';
                    $skor = $row['skor'] ?? 0;
                    $tanggalRaw = $row['tanggal'] ?? null;
                    $tanggal = $tanggalRaw ? \Carbon\Carbon::parse($tanggalRaw)->translatedFormat('d M Y') : '-';
                @endphp
                <div class="flex items-center gap-3 rounded-xl border border-slate-100 p-3">
                    <span class="le-stat__icon {{ $status === 'Lulus' ? 'le-tint-green' : 'le-tint-rose' }}" style="width:42px;height:42px;font-size:18px">
                        <i class="bi {{ $status === 'Lulus' ? 'bi-check-lg' : 'bi-x-lg' }}"></i>
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-sm text-slate-900 m-0 truncate">{{ $materiJudul }}</p>
                        <p class="text-xs text-slate-500 m-0">{{ $tanggal }} · {{ $status }}</p>
                    </div>
                    <p class="font-extrabold text-slate-900 m-0">{{ $skor }}</p>
                </div>
            @empty
                <p class="le-empty m-0">Belum ada hasil kuis yang tersimpan.</p>
            @endforelse
        </div>
    </div>
@endsection
