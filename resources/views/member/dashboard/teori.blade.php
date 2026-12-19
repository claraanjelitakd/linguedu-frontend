@extends('member.dashboard.main')

@section('title', 'Teori Pembelajaran')
@section('page_title', 'Teori')

@section('style')
    <style>
        .toc-link { display: flex; align-items: center; gap: 10px; padding: 9px 12px; border-radius: 10px; font-size: 14px; font-weight: 600; color: #64748b; }
        .toc-link:hover { background: #f5f7fb; color: #0f172a; }
        .toc-link.active { background: #eef2ff; color: #4338ca; }
        .teori-progress-bg { fill: none; stroke: #eef0f6; stroke-width: 3.2; }
        .teori-progress-fill { fill: none; stroke: #4f46e5; stroke-width: 3.2; stroke-linecap: round; transition: stroke-dasharray .2s; }
        .teori-progress-linear-fill { transition: width .2s; }
        .teori-prose p { margin: 0; color: #475569; line-height: 1.8; }
    </style>
@endsection

@section('content')
    @php
        $slug = $slug ?? (request()->route('slug') ?? 'introduction-to-programming');

        // Judul ambil dari materi kalau ada
        $title = $materi['judul'] ?? ucwords(str_replace('-', ' ', $slug));

        // Field teori dari DB (kalau kosong, pakai text default kamu)
        $overview =
            $teori['overview'] ??
            'Introduction to Programming membahas fondasi pemrograman yang penting: cara menulis perintah kepada komputer, memahami alur logika program, dan membangun solusi dari masalah sederhana. Materi ini dirancang khusus untuk pemula yang belum memiliki pengalaman pemrograman sebelumnya.';

        $kenapaPenting =
            $teori['kenapa_penting'] ??
            "• Belajar berpikir logis dan sistematis.\n• Industri teknologi berkembang pesat.\n• Bisa mengotomatisasi tugas sehari-hari.";

        $konsepDasar =
            $teori['konsep_dasar'] ??
            "1. Variabel: wadah untuk menyimpan data.\n2. Tipe data: angka, teks, boolean.\n3. Kontrol alur: if/else, looping.";

        $contohPraktik = $teori['contoh_praktik'] ?? 'function isEven(n) { return n % 2 === 0; }';

        $ringkasan =
            $teori['ringkasan'] ?? 'Fokus pada logika dasar. Setelah paham, lanjut ke materi yang lebih kompleks.';

        $quizUrl = route('member.kuis.show', ['slug' => $slug]);
    @endphp

    @include('member.dashboard.partials.lesson-steps', ['active' => 2, 'slug' => $slug])

    {{-- HEADER --}}
    <div class="le-hero mb-6">
        <div class="relative z-10 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="le-badge le-badge--glass"><i class="bi bi-book"></i> Pelajaran Baru</span>
                <h1 class="text-2xl md:text-3xl font-extrabold mt-3 mb-2">{{ $title }}</h1>
                <p class="text-white/80 m-0 max-w-2xl">
                    Materi pembelajaran interaktif untuk memahami konsep dengan lebih mendalam dan praktik langsung.
                </p>
            </div>
            <a href="{{ url()->previous() }}" class="le-btn le-btn--white le-btn--sm self-start md:self-auto">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- MAIN CONTENT --}}
        <div class="lg:col-span-2">
            <article class="le-card le-card__body teori-prose">
                <section id="overview" class="pb-7">
                    <h2 class="flex items-center gap-3 text-lg font-extrabold mb-3">
                        <span class="le-stat__icon le-tint-brand" style="width:36px;height:36px;font-size:16px"><i class="bi bi-stars"></i></span> 1. Overview
                    </h2>
                    <p>{!! nl2br(e($overview)) !!}</p>
                </section>

                <section id="why" class="py-7 border-t border-slate-100">
                    <h2 class="flex items-center gap-3 text-lg font-extrabold mb-3">
                        <span class="le-stat__icon le-tint-rose" style="width:36px;height:36px;font-size:16px"><i class="bi bi-rocket-takeoff"></i></span> 2. Kenapa Penting?
                    </h2>
                    <ul class="space-y-2 list-none p-0 m-0">
                        @foreach (preg_split('/\r\n|\r|\n/', $kenapaPenting) as $item)
                            @if (trim($item) !== '')
                                <li class="flex gap-3 text-slate-600"><i class="bi bi-check2-circle text-brand-500 mt-0.5"></i><span>{!! e(ltrim($item, '• ')) !!}</span></li>
                            @endif
                        @endforeach
                    </ul>
                </section>

                <section id="concepts" class="py-7 border-t border-slate-100">
                    <h2 class="flex items-center gap-3 text-lg font-extrabold mb-3">
                        <span class="le-stat__icon le-tint-amber" style="width:36px;height:36px;font-size:16px"><i class="bi bi-lightbulb"></i></span> 3. Konsep Dasar
                    </h2>
                    <ol class="space-y-2 list-decimal pl-5 m-0 text-slate-600">
                        @foreach (preg_split('/\r\n|\r|\n/', $konsepDasar) as $item)
                            @if (trim($item) !== '')
                                <li>{!! e($item) !!}</li>
                            @endif
                        @endforeach
                    </ol>
                </section>

                <section id="examples" class="py-7 border-t border-slate-100">
                    <h2 class="flex items-center gap-3 text-lg font-extrabold mb-3">
                        <span class="le-stat__icon le-tint-teal" style="width:36px;height:36px;font-size:16px"><i class="bi bi-chat-square-quote"></i></span> 4. Contoh Praktik
                    </h2>
                    <pre class="m-0 rounded-xl bg-slate-900 text-slate-100 p-4 text-sm overflow-x-auto whitespace-pre-wrap"><code>{{ $contohPraktik }}</code></pre>
                </section>

                <section id="summary" class="pt-7 border-t border-slate-100">
                    <h2 class="flex items-center gap-3 text-lg font-extrabold mb-3">
                        <span class="le-stat__icon le-tint-violet" style="width:36px;height:36px;font-size:16px"><i class="bi bi-bookmark-star"></i></span> 5. Ringkasan
                    </h2>
                    <p>{!! nl2br(e($ringkasan)) !!}</p>

                    {{-- CALL TO ACTION --}}
                    <div class="mt-7 rounded-2xl bg-brand-50 border border-brand-100 p-5 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
                        <div>
                            <p class="font-extrabold text-slate-900 m-0">Sudah paham materinya?</p>
                            <p class="text-sm text-slate-500 m-0">Uji pemahamanmu dengan kuis singkat.</p>
                        </div>
                        <a href="{{ $quizUrl }}" class="le-btn le-btn--primary le-btn--lg">
                            Mulai Kuis Sekarang <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </section>
            </article>
        </div>

        {{-- SIDEBAR --}}
        <div>
            <div class="lg:sticky lg:top-24 space-y-4">
                <div class="le-card le-card__body">
                    <p class="le-eyebrow m-0 mb-3">Daftar Isi</p>
                    <nav class="flex flex-col gap-1">
                        <a class="toc-link active" href="#overview"><i class="bi bi-1-circle"></i> Overview</a>
                        <a class="toc-link" href="#why"><i class="bi bi-2-circle"></i> Kenapa Penting?</a>
                        <a class="toc-link" href="#concepts"><i class="bi bi-3-circle"></i> Konsep Dasar</a>
                        <a class="toc-link" href="#examples"><i class="bi bi-4-circle"></i> Contoh Praktik</a>
                        <a class="toc-link" href="#summary"><i class="bi bi-5-circle"></i> Ringkasan</a>
                    </nav>
                </div>

                <div class="le-card le-card__body hidden lg:block">
                    <p class="le-eyebrow m-0 mb-4">Progress Membaca</p>
                    <div class="flex items-center gap-4">
                        <div class="relative w-20 h-20 flex-none">
                            <svg viewBox="0 0 36 36" class="w-full h-full">
                                <path class="teori-progress-bg" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831"></path>
                                <path class="teori-progress-fill" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" style="stroke-dasharray: 0, 100;"></path>
                            </svg>
                            <span class="absolute inset-0 grid place-items-center text-sm font-extrabold text-slate-900" id="read-percent">0%</span>
                        </div>
                        <div class="flex-1">
                            <div class="le-progress"><span class="teori-progress-linear-fill" style="width: 0%"></span></div>
                            <p class="text-xs text-slate-500 mt-2 mb-0">Scroll untuk membaca</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Script Scroll Spy & Progress (punyamu yang tadi, aku biarkan) --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('.toc-link');
            const circleFill = document.querySelector('.teori-progress-fill');
            const linearFill = document.querySelector('.teori-progress-linear-fill');
            const percentText = document.getElementById('read-percent');

            function onScroll() {
                let current = '';
                const scrollPos = window.scrollY + 150;

                sections.forEach(section => {
                    if (section.offsetTop <= scrollPos) {
                        current = section.getAttribute('id');
                    }
                });

                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href').includes(current)) {
                        link.classList.add('active');
                    }
                });

                const scrollTop = window.scrollY;
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;
                const scrolled = (scrollTop / docHeight) * 100;
                const finalPercent = Math.min(100, Math.max(0, scrolled));

                if (circleFill) circleFill.style.strokeDasharray = `${finalPercent}, 100`;
                if (linearFill) linearFill.style.width = `${finalPercent}%`;
                if (percentText) percentText.innerText = Math.round(finalPercent) + '%';
            }

            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    const targetSection = document.querySelector(targetId);
                    if (targetSection) {
                        window.scrollTo({
                            top: targetSection.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            window.addEventListener('scroll', onScroll);
        });
    </script>
@endsection
