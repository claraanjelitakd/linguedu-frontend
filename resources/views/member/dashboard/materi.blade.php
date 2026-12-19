@extends('member.dashboard.main')

@section('title', 'Materi Pembelajaran')
@section('page_title', 'Materi Belajar')

@section('content')
    @php
        $levelMeta = [
            1 => ['name' => 'Beginner', 'cta' => 'Mulai Belajar', 'empty' => 'Belum ada materi di Level 1.', 'next' => 'Buka Level 2', 'doneText' => 'Level 1 Selesai (Level 2 Terbuka)', 'grad' => 'from-indigo-500 to-violet-500'],
            2 => ['name' => 'Elementary', 'cta' => 'Lanjutkan', 'empty' => 'Belum ada materi di Level 2.', 'next' => 'Buka Level 3', 'doneText' => 'Level 2 Selesai (Level 3 Terbuka)', 'grad' => 'from-sky-500 to-indigo-500'],
            3 => ['name' => 'Intermediate', 'cta' => 'Lanjutkan', 'empty' => 'Belum ada materi di Level 3.', 'next' => 'Buka Sertifikasi', 'doneText' => 'Level 3 Selesai (Sertifikasi Terbuka)', 'grad' => 'from-fuchsia-500 to-rose-500'],
        ];
        $levelItems = [1 => $materiLevel1, 2 => $materiLevel2, 3 => $materiLevel3];
        $levelFinished = [1 => $isLevel1Finished ?? false, 2 => $isLevel2Finished ?? false, 3 => $isLevel3Finished ?? false];
    @endphp

    <div class="le-page-head">
        <div>
            <h1>Materi Pembelajaran</h1>
            <p>Selesaikan setiap materi di tiap level untuk membuka level berikutnya.</p>
        </div>

        <div class="le-tabs level-buttons" role="tablist">
            {{-- LEVEL 1 (selalu bisa) --}}
            <button class="le-tab is-active" id="btnLevel1">Level 1</button>

            {{-- LEVEL 2 --}}
            @if (isset($userLevel) && $userLevel >= 2)
                <button class="le-tab" id="btnLevel2" onclick="showLevel(2)">
                    Level 2 <i class="bi bi-unlock"></i>
                </button>
            @else
                <button class="le-tab" id="btnLevel2" disabled>
                    Level 2 <i class="bi bi-lock-fill"></i>
                </button>
            @endif

            {{-- LEVEL 3 --}}
            @if (isset($userLevel) && $userLevel >= 3)
                <button class="le-tab" id="btnLevel3" onclick="showLevel(3)">
                    Level 3 <i class="bi bi-unlock"></i>
                </button>
            @else
                <button class="le-tab" id="btnLevel3" disabled>
                    Level 3 <i class="bi bi-lock-fill"></i>
                </button>
            @endif
        </div>
    </div>

    @foreach ($levelItems as $lv => $items)
        <section class="{{ $lv > 1 ? 'd-none' : '' }}" id="level{{ $lv }}">
            <div class="flex items-center gap-2 mb-4">
                <span class="le-badge le-badge--brand">Level {{ $lv }}</span>
                <span class="text-sm text-slate-500">{{ $levelMeta[$lv]['name'] }} · {{ count($items) }} materi</span>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @forelse ($items as $m)
                    <article class="le-card le-card--hover overflow-hidden flex flex-col materi-card">
                        <div class="relative h-40 bg-gradient-to-br {{ $levelMeta[$lv]['grad'] }}">
                            <img src="{{ $m['img'] }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $m['title'] }}"
                                onerror="this.style.display='none';">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/50 to-transparent"></div>
                            <span class="absolute left-4 top-4 le-badge le-badge--glass"><i class="bi bi-play-circle-fill"></i> Video + Teori + Kuis</span>
                            @if ($m['progress'] >= 100)
                                <span class="absolute right-4 top-4 le-badge le-badge--success"><i class="bi bi-check-circle-fill"></i> Selesai</span>
                            @endif
                        </div>
                        <div class="p-5 flex flex-col flex-1">
                            <h3 class="text-base font-extrabold m-0">{{ $m['title'] }}</h3>
                            <p class="text-sm text-slate-500 mt-1 mb-0 flex-1">{{ $m['desc'] }}</p>
                            <div class="mt-4">
                                <div class="flex items-center justify-between text-xs font-semibold text-slate-500 mb-1.5">
                                    <span>Progres</span><span>{{ $m['progress'] }}%</span>
                                </div>
                                <div class="le-progress"><span style="width: {{ $m['progress'] }}%;"></span></div>
                            </div>
                            <a href="{{ route('member.video', ['slug' => $m['slug']]) }}" class="le-btn le-btn--primary le-btn--block mt-4">
                                <i class="bi bi-play-fill"></i> {{ $levelMeta[$lv]['cta'] }}
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="le-card le-empty sm:col-span-2 xl:col-span-3">
                        <i class="bi bi-journal-x"></i>
                        <p class="m-0">{{ $levelMeta[$lv]['empty'] }}</p>
                    </div>
                @endforelse
            </div>

            <div class="le-card le-card__body mt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <span class="le-stat__icon {{ $levelFinished[$lv] ? 'le-tint-green' : 'le-tint-brand' }}">
                        <i class="bi {{ $levelFinished[$lv] ? 'bi-trophy-fill' : 'bi-flag-fill' }}"></i>
                    </span>
                    <div>
                        <p class="font-extrabold text-slate-900 m-0">Target Level {{ $lv }}</p>
                        <p class="text-sm text-slate-500 m-0">Selesaikan semua materi & kuis untuk {{ strtolower($levelMeta[$lv]['next']) }}.</p>
                    </div>
                </div>
                @if ($levelFinished[$lv])
                    @if (isset($userLevel) && $userLevel > $lv)
                        <button class="le-btn le-btn--success" disabled>
                            <i class="bi bi-check-circle-fill"></i> {{ $levelMeta[$lv]['doneText'] }}
                        </button>
                    @else
                        <button onclick="unlockLevel({{ $lv }})" class="le-btn le-btn--primary">
                            <i class="bi bi-unlock-fill"></i> Tandai Level {{ $lv }} Selesai & {{ $levelMeta[$lv]['next'] }}
                        </button>
                    @endif
                @else
                    <button class="le-btn le-btn--ghost" disabled title="Selesaikan semua materi & kuis dulu!">
                        <i class="bi bi-lock-fill"></i> Selesaikan Semua Materi Level {{ $lv }} Dulu
                    </button>
                @endif
            </div>
        </section>
    @endforeach

    <script src="{{ asset('js/materi.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const apiAuth = 'Bearer ' + @json(session('api_token'));

        function unlockLevel(currentLevel) {
            Swal.fire({
                title: 'Naik Level?',
                text: "Kamu akan membuka level " + (currentLevel + 1),
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Ya, Buka Level Berikutnya!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Membuka kunci level...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    fetch('http://127.0.0.1:8000/api/member/level-up', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'Authorization': apiAuth
                            },
                            body: JSON.stringify({
                                current_level: currentLevel
                            })
                        })
                        .then(res => res.json())
                        .then(data => {
                            Swal.close();

                            if (data.new_level) {
                                Swal.fire({
                                    title: 'Selamat!',
                                    text: 'Level ' + data.new_level + ' berhasil dibuka! 🎉',
                                    icon: 'success'
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire('Gagal', data.message || 'Gagal update level', 'error');
                            }
                        })
                        .catch(err => {
                            console.error(err);
                            Swal.fire('Ups!', 'Terjadi kesalahan koneksi.', 'error');
                        });
                }
            })
        }

        function showLevel(level) {
            document.getElementById('level1').classList.add('d-none');
            document.getElementById('level2').classList.add('d-none');
            document.getElementById('level3').classList.add('d-none');

            document.getElementById('level' + level).classList.remove('d-none');
            updateButtonStyles(level);
        }

        function updateButtonStyles(activeLevel) {
            const btn1 = document.getElementById('btnLevel1');
            const btn2 = document.getElementById('btnLevel2');
            const btn3 = document.getElementById('btnLevel3');

            if (btn1) btn1.className = 'le-tab';
            if (btn2 && !btn2.disabled) btn2.className = 'le-tab';
            if (btn3 && !btn3.disabled) btn3.className = 'le-tab';

            const activeBtn = document.getElementById('btnLevel' + activeLevel);
            if (activeBtn) activeBtn.className = 'le-tab is-active';
        }

        document.getElementById('btnLevel1').addEventListener('click', function() {
            showLevel(1);
        });

        document.addEventListener('DOMContentLoaded', function() {
            showLevel(1);
        });
    </script>
@endsection
