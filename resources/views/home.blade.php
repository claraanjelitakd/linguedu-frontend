@extends('layouts.main')
@section('title', 'LinguEdu - Home')

@section('content')

    <!-- Hero -->
    <section class="relative overflow-hidden" style="background: radial-gradient(80% 90% at 100% 0%, #ede9fe 0%, transparent 60%), radial-gradient(60% 70% at 0% 100%, #e0e7ff 0%, transparent 60%), #fff;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 md:py-24 grid gap-12 lg:grid-cols-2 items-center">
            <div class="animate-fadeIn">
                <span class="le-badge le-badge--brand"><i class="bi bi-stars"></i> Platform belajar bahasa #1 untukmu</span>
                <h1 class="text-4xl md:text-6xl font-extrabold leading-[1.05] mt-5 mb-5 text-slate-900">
                    Belajar Bahasa Dunia dengan <span class="text-brand-600">LinguEdu</span>
                </h1>
                <p class="text-lg text-slate-500 max-w-xl mb-8">
                    Tingkatkan kemampuanmu & raih sertifikasi internasional bersama kami. Materi berjenjang, kuis otomatis, dan laporan progres dalam satu aplikasi.
                </p>
                <div class="flex flex-wrap gap-3">
                    <button id="getStartedBtn" type="button" aria-haspopup="dialog" aria-controls="authModal"
                        class="le-btn le-btn--primary le-btn--lg">
                        Mulai Sekarang <i class="bi bi-arrow-right"></i>
                    </button>
                    <a href="#paket" class="le-btn le-btn--ghost le-btn--lg">Lihat Paket</a>
                </div>
                <div class="mt-10 flex items-center gap-6 text-sm text-slate-500">
                    <div class="flex items-center gap-2"><i class="bi bi-patch-check-fill text-brand-600 text-lg"></i> Sertifikat resmi</div>
                    <div class="flex items-center gap-2"><i class="bi bi-phone-fill text-brand-600 text-lg"></i> Bisa di HP</div>
                    <div class="hidden sm:flex items-center gap-2"><i class="bi bi-lightning-charge-fill text-brand-600 text-lg"></i> Kuis otomatis</div>
                </div>
            </div>

            {{-- Preview aplikasi --}}
            <div class="relative mx-auto w-full max-w-md lg:max-w-none" aria-hidden="true">
                <div class="le-card p-5 md:p-6 shadow-2xl">
                    <div class="le-hero p-5">
                        <div class="relative z-10">
                            <p class="text-xs text-white/75 m-0">Halo, Nadia! 👋</p>
                            <p class="font-extrabold text-xl mt-1 mb-3">Bahasa Inggris · Basic</p>
                            <div class="le-progress le-progress--light"><span style="width: 68%"></span></div>
                            <p class="text-xs text-white/75 mt-2 mb-0">68% selesai · Level 2</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-4 gap-2 mt-4">
                        <div class="le-tile p-3"><span class="le-stat__icon le-tint-brand"><i class="bi bi-journal-richtext"></i></span>Materi</div>
                        <div class="le-tile p-3"><span class="le-stat__icon le-tint-green"><i class="bi bi-graph-up-arrow"></i></span>Progress</div>
                        <div class="le-tile p-3"><span class="le-stat__icon le-tint-amber"><i class="bi bi-trophy-fill"></i></span>Ujian</div>
                        <div class="le-tile p-3"><span class="le-stat__icon le-tint-violet"><i class="bi bi-award-fill"></i></span>Sertifikat</div>
                    </div>
                    <div class="mt-4 space-y-2">
                        @foreach ([['Greetings and Introductions', 'Lulus · 100', 'le-tint-green', 'bi-check-lg'], ['Simple Present Tense', 'Sedang dipelajari', 'le-tint-brand', 'bi-play-fill']] as $row)
                            <div class="flex items-center gap-3 rounded-xl border border-slate-100 p-3">
                                <span class="le-stat__icon {{ $row[2] }}" style="width:38px;height:38px;font-size:16px"><i class="bi {{ $row[3] }}"></i></span>
                                <div class="flex-1">
                                    <p class="text-sm font-bold m-0">{{ $row[0] }}</p>
                                    <p class="text-xs text-slate-500 m-0">{{ $row[1] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="absolute -left-4 -bottom-6 hidden md:flex le-card px-4 py-3 items-center gap-3 shadow-xl">
                    <span class="le-stat__icon le-tint-amber" style="width:40px;height:40px;font-size:18px"><i class="bi bi-trophy-fill"></i></span>
                    <div>
                        <p class="text-xs text-slate-500 m-0">Nilai kuis</p>
                        <p class="font-extrabold m-0">100 / 100</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Modal Pilihan Login / Register -->
    <div id="authModal" class="le-modal-backdrop hidden">
        <div class="le-modal le-modal--lg relative animate-fadeSlide" role="dialog" aria-modal="true" aria-labelledby="authModalTitle" tabindex="-1">
            <button id="closeModal" class="le-icon-btn absolute top-4 right-4" aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
            <h2 id="authModalTitle" class="text-2xl font-extrabold text-center mt-2 mb-2">Selamat Datang di LinguEdu!</h2>
            <p class="text-center text-slate-500 mb-8">Pilih opsi untuk melanjutkan</p>

            <div class="grid sm:grid-cols-2 gap-4">
                <!-- Login Card -->
                <a href="{{ route('login') }}" class="group le-card le-card--hover p-6 text-center block">
                    <span class="le-stat__icon le-tint-brand mx-auto" style="width:56px;height:56px;font-size:24px"><i class="bi bi-box-arrow-in-right"></i></span>
                    <h3 class="text-lg font-extrabold mt-4 mb-1">Sudah Punya Akun?</h3>
                    <p class="text-sm text-slate-500 m-0">Masuk ke akunmu dan lanjutkan progres belajarmu.</p>
                    <span class="mt-4 inline-flex items-center gap-1 text-sm text-brand-600 font-bold">Login Sekarang <i class="bi bi-arrow-right"></i></span>
                </a>

                <!-- Register Card -->
                <a href="{{ route('register.simulasi') }}" class="group le-card le-card--hover p-6 text-center block">
                    <span class="le-stat__icon le-tint-amber mx-auto" style="width:56px;height:56px;font-size:24px"><i class="bi bi-stars"></i></span>
                    <h3 class="text-lg font-extrabold mt-4 mb-1">Baru di LinguEdu?</h3>
                    <p class="text-sm text-slate-500 m-0">Daftar sekarang dan pilih program bahasa impianmu.</p>
                    <span class="mt-4 inline-flex items-center gap-1 text-sm text-amber-600 font-bold">Daftar Sekarang <i class="bi bi-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Aman: cek elemen sebelum menambahkan listener
            const btn = document.getElementById('getStartedBtn');
            const modal = document.getElementById('authModal');
            const close = document.getElementById('closeModal');

            if (btn && modal) {
                btn.addEventListener('click', () => {
                    modal.classList.remove('hidden');
                    // mencegah scroll body saat modal terbuka
                    document.body.classList.add('overflow-hidden');
                    // fokus pada modal untuk aksesibilitas
                    modal.querySelector('[role]')?.focus?.();
                });
            }

            if (close && modal) {
                close.addEventListener('click', () => {
                    modal.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                });
            }

            if (modal) {
                // klik di luar konten modal untuk menutup
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                    }
                });
                // tutup dengan ESC
                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                        modal.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                    }
                });
            }

            // Animasi sederhana
            document.querySelectorAll('.animate-fadeIn').forEach(el => {
                el.style.opacity = 0;
                setTimeout(() => {
                    el.style.transition = 'opacity 1s ease';
                    el.style.opacity = 1;
                }, 300);
            });
        </script>
    @endpush

    <!-- Keunggulan Section -->
    <section id="fitur" class="py-16 md:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="le-eyebrow m-0">Kenapa LinguEdu</p>
                <h2 class="text-3xl md:text-4xl font-extrabold mt-2 mb-3">Keunggulan Kami</h2>
                <p class="text-slate-500 m-0">Semua yang kamu butuhkan untuk belajar bahasa secara terarah.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ([['bi-mortarboard-fill', 'le-tint-brand', 'Sertifikasi Internasional', 'Dapatkan sertifikat resmi diakui dunia.'], ['bi-person-video3', 'le-tint-green', 'Native Speaker', 'Belajar langsung dari pengajar luar negeri.'], ['bi-phone-fill', 'le-tint-sky', 'Fleksibel', 'Akses kelas kapan pun, di mana pun.'], ['bi-gem', 'le-tint-violet', 'Materi Premium', 'Koleksi materi terkurasi oleh ahli bahasa.']] as $f)
                    <div class="le-card le-card--hover le-card__body">
                        <span class="le-stat__icon {{ $f[1] }}"><i class="bi {{ $f[0] }}"></i></span>
                        <h3 class="text-lg font-extrabold mt-4 mb-1">{{ $f[2] }}</h3>
                        <p class="text-sm text-slate-500 m-0">{{ $f[3] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Program Bahasa Section -->
    <section id="program" class="py-16 md:py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="le-eyebrow m-0">Pilih bahasamu</p>
                <h2 class="text-3xl md:text-4xl font-extrabold mt-2 mb-3">Program Bahasa</h2>
                <p class="text-slate-500 m-0">Tiga bahasa populer dengan jalur belajar yang jelas.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-5">
                @foreach ([['flag' => 'gb', 'nama' => 'Bahasa Inggris', 'detail' => ['TOEFL', 'IELTS', 'Business English', 'Conversation']], ['flag' => 'jp', 'nama' => 'Bahasa Jepang', 'detail' => ['JLPT N5-N1', 'Kanji Master', 'Daily Conversation']], ['flag' => 'kr', 'nama' => 'Bahasa Korea', 'detail' => ['TOPIK I & II', 'K-Drama Korean', 'Hangul Master']]] as $lang)
                    <div class="le-card le-card--hover le-card__body">
                        <div class="flex items-center gap-4 mb-5">
                            <img src="https://flagcdn.com/w160/{{ $lang['flag'] }}.png" alt="{{ $lang['nama'] }}"
                                class="w-14 h-10 object-cover rounded-lg shadow-sm ring-1 ring-slate-200">
                            <h3 class="text-xl font-extrabold m-0">{{ $lang['nama'] }}</h3>
                        </div>
                        <ul class="space-y-2 list-none p-0 m-0">
                            @foreach ($lang['detail'] as $d)
                                <li class="flex items-center gap-2 text-sm text-slate-600"><i class="bi bi-check-circle-fill text-brand-500"></i> {{ $d }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Paket Section -->
    <section id="paket" class="py-16 md:py-24 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <p class="le-eyebrow m-0">Harga</p>
                <h2 class="text-3xl md:text-4xl font-extrabold mt-2 mb-3">Pilih Paket Belajar</h2>
                <p class="text-slate-500 m-0">Mulai dari dasar sampai siap ujian sertifikasi.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-5 items-stretch">
                @forelse ($paket as $index => $p)
            @php
                $nama = $p['nama_paket'] ?? 'Paket ' . ($index + 1);
                $isFav = strtolower($nama) === 'intermediate'; // tandai paket favorit

                // bullet default berdasarkan nama paket (kalau di DB belum ada deskripsi)
                $defaultBullets = match (strtolower($nama)) {
                    'basic' => [
                        '🔹 8x Modul Video Interaktif',
                        '🔹 Latihan Soal Setiap Bab',
                        '🔹 Akses Quiz Otomatis dan Skor Langsung',
                        '🔹 Sertifikat Level Dasar (CEFR A1–A2)',
                        '🔹 Durasi akses 3 bulan',
                        '🔹 Cocok untuk pemula tanpa pengalaman',
                    ],
                    'intermediate' => [
                        '⭐ 12x Modul Terstruktur + Challenge Mingguan',
                        '⭐ Simulasi Listening & Reading Adaptif',
                        '⭐ Sistem Penilaian Otomatis per Level',
                        '⭐ Sertifikat Level Menengah (CEFR B1–B2)',
                        '⭐ Durasi akses 6 bulan',
                        '⭐ Fitur “Retry Quiz” & Progress Tracking Realtime',
                        '⭐ Unlock Badge & Leveling Achievement',
                    ],
                    default => [
                        '🏅 Modul advanced + ujian akhir',
                        '🏅 Akses semua level sebelumnya',
                        '🏅 Sertifikat resmi LinguEdu',
                        '🏅 Simulasi tes global',
                        '🏅 Durasi akses panjang + laporan hasil ujian',
                    ],
                };

                // kalau di DB ada kolom "deskripsi" (teks multi-baris), kita pecah jadi bullet
                $desc = $p['deskripsi'] ?? '';
                $bullets = [];

                if (trim($desc) !== '') {
                    $lines = preg_split("/[\r\n]+/", $desc);
                    foreach ($lines as $line) {
                        $line = trim($line);
                        if ($line !== '') {
                            $bullets[] = $line;
                        }
                    }
                }

                if (empty($bullets)) {
                    $bullets = $defaultBullets;
                }
            @endphp

                    <div class="relative flex flex-col rounded-3xl p-7 {{ $isFav ? 'text-white shadow-2xl md:-my-3' : 'le-card' }}"
                        @if ($isFav) style="background: radial-gradient(120% 140% at 100% 0%, #8b5cf6 0%, transparent 55%), linear-gradient(150deg, #312e81, #4f46e5);" @endif>
                        @if ($isFav)
                            <span class="absolute -top-3 right-6 le-badge" style="background:#fbbf24;color:#422006">
                                <i class="bi bi-fire"></i> Terfavorit!
                            </span>
                        @endif

                        <h3 class="text-2xl font-extrabold m-0 {{ $isFav ? 'text-white' : '' }}" @if ($isFav) style="color:#fff" @endif>
                            {{ $nama }}
                        </h3>
                        @if (isset($p['harga']))
                            <p class="mt-2 mb-0">
                                <span class="text-3xl font-extrabold">Rp{{ number_format($p['harga'], 0, ',', '.') }}</span>
                                <span class="text-sm {{ $isFav ? 'text-white/70' : 'text-slate-500' }}">/ paket</span>
                            </p>
                        @endif

                        <ul class="space-y-3 my-6 text-sm list-none p-0 flex-1 {{ $isFav ? 'text-white/90' : 'text-slate-600' }}">
                            @foreach ($bullets as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>

                        <a href="{{ route('register.simulasi') }}"
                            class="le-btn le-btn--lg le-btn--block {{ $isFav ? 'le-btn--white' : 'le-btn--primary' }}">
                            Pilih Paket {{ $nama }}
                        </a>
                    </div>
                @empty
                    <p class="md:col-span-3 le-empty">
                        Belum ada paket yang terdaftar di sistem.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="bg-white py-16">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="le-hero text-center py-12">
                <div class="relative z-10">
                    <h2 class="text-3xl font-extrabold m-0">Siap mulai belajar hari ini?</h2>
                    <p class="text-white/80 mt-3 mb-7">Daftar dalam 3 langkah, pilih paket dan bahasa, lalu mulai materi pertamamu.</p>
                    <a href="{{ route('register.simulasi') }}" class="le-btn le-btn--white le-btn--lg">Daftar Sekarang <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
@endsection
