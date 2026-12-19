@extends('member.dashboard.main')

@section('title', 'Ujian Sertifikasi')
@section('page_title', 'Ujian Sertifikasi')

@section('style')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .quiz-card { position: relative; overflow: hidden; background: #fff; border: 1px solid #e8ecf4; border-radius: 18px; padding: 22px; box-shadow: 0 1px 2px rgba(15,23,42,.04); transition: border-color .2s, box-shadow .2s; }
        .quiz-card.active { border-color: #c7d2fe; box-shadow: 0 0 0 4px rgba(99,102,241,.08); }
        .quiz-card.active::before { content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px; background: linear-gradient(to bottom, #6366f1, #8b5cf6); }
        .question-text { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 4px; line-height: 1.6; }
        .options-group { display: flex; flex-direction: column; gap: 10px; }
        .option-input { display: none; }
        .option-label { display: flex; align-items: center; padding: 12px 14px; border: 1.5px solid #e2e8f0; border-radius: 14px; cursor: pointer; transition: all .15s; font-size: 15px; color: #475569; font-weight: 600; background: #fff; }
        .option-label:hover { border-color: #a5b4fc; background: #f8f9ff; }
        .option-input:checked + .option-label { background: #eef2ff; border-color: #4f46e5; color: #3730a3; }
        .option-label .text-lg { font-size: 15px !important; line-height: 1.5; }
        .option-label .bg-blue-600 { background: #4f46e5 !important; }
        .btn-reset-answer { font-size: 13px; color: #94a3b8; background: none; border: none; cursor: pointer; margin-top: 12px; display: inline-flex; align-items: center; gap: 6px; padding: 4px 0; font-weight: 600; }
        .btn-reset-answer:hover { color: #ef4444; }
        .status-box { background: #fff; border: 1px solid #e8ecf4; border-radius: 18px; box-shadow: 0 1px 2px rgba(15,23,42,.04), 0 4px 16px rgba(15,23,42,.04); padding: 22px; }
        .progress-text-big { font-size: 44px; font-weight: 800; color: #0f172a; line-height: 1; }
        .custom-progress-track { height: 10px; background: #eef0f6; border-radius: 99px; overflow: hidden; }
        .custom-progress-fill { height: 100%; background: linear-gradient(90deg, #6366f1, #8b5cf6); transition: width .4s; border-radius: 99px; }
        .btn-submit-container { position: relative; z-index: 10; }
        .btn-submit-main { background: #4f46e5; color: #fff; border: none; border-radius: 14px; font-size: 15px; box-shadow: 0 8px 20px rgba(79,70,229,.3); transition: background .15s, transform .1s; }
        .btn-submit-main:hover { background: #4338ca; color: #fff; }
        .btn-submit-main:active { transform: translateY(1px); }
        .le-spinner { width: 36px; height: 36px; border-radius: 999px; border: 4px solid #e0e7ff; border-top-color: #4f46e5; animation: le-spin 1s linear infinite; margin: 0 auto 12px; }
        @keyframes le-spin { to { transform: rotate(360deg); } }
    </style>
@endsection

@section('content')
    {{-- HEADER --}}
    <div class="le-hero mb-6">
        <div class="relative z-10">
            <span class="le-badge le-badge--glass"><i class="bi bi-patch-check-fill"></i> UJIAN SERTIFIKASI</span>
            <h1 class="text-2xl md:text-3xl font-extrabold mt-3 mb-2">Ujian Kompetensi</h1>
            <p class="text-white/80 m-0 max-w-2xl">
                Buktikan kemampuanmu. Jawab dengan teliti untuk mencapai nilai kelulusan <strong class="text-white">70</strong>.
            </p>
        </div>
    </div>

    {{-- ALERT ERROR --}}
    @if (session('error'))
        <div class="le-alert le-alert--danger mb-6" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <form id="examForm">
        <div class="flex flex-col lg:flex-row gap-6 items-start">

            {{-- KOLOM KIRI: SOAL --}}
            <div class="w-full lg:w-2/3 order-2 lg:order-1">

                {{-- INFO COURSE --}}
                <div id="course-info-box" class="le-card le-card__body mb-5 hidden">
                    <div class="flex items-center gap-4">
                        <span class="le-stat__icon le-tint-brand"><i class="bi bi-journal-bookmark-fill"></i></span>
                        <div>
                            <h5 class="text-lg font-extrabold m-0" id="course-title"></h5>
                            <p class="text-slate-500 text-sm mt-1 mb-0" id="course-sub"></p>
                        </div>
                    </div>
                </div>

                {{-- CONTAINER SOAL --}}
                <div class="space-y-4" id="daftar-soal-container">
                    <div class="le-card kiko-wait" role="status">
                        @include('partials.mascot', ['class' => 'kiko--hop'])
                        <p class="kiko-loader__label">MENYIAPKAN UJIAN...</p>
                        <p class="kiko-fact" data-kiko-fact></p>
                    </div>
                </div>

                {{-- TOMBOL SUBMIT --}}
                <div class="pt-6 hidden btn-submit-container" id="tombol-submit-container">
                    <button type="button" onclick="submitExam()"
                        class="w-full btn-submit-main py-4 flex items-center justify-center gap-3 font-bold">
                        <i class="bi bi-send-check-fill text-xl"></i>
                        <span>Kirim Jawaban Sekarang</span>
                    </button>
                </div>
            </div>

            {{-- KOLOM KANAN: PROGRESS --}}
            <div class="w-full lg:w-1/3 order-1 lg:order-2">
                <div class="lg:sticky lg:top-24 space-y-4">
                    <div class="status-box">
                        <div class="flex items-center justify-between lg:block lg:text-center mb-4">
                            <p class="le-eyebrow m-0 lg:mb-3">Progress Pengerjaan</p>
                            <span id="progress-text" class="progress-text-big">0%</span>
                        </div>

                        <div class="custom-progress-track mb-4 w-full">
                            <div class="custom-progress-fill" style="width: 0%"></div>
                        </div>

                        <div class="le-alert le-alert--info">
                            <i class="bi bi-info-circle-fill"></i>
                            <span id="status-message" class="font-medium">
                                Selesaikan seluruh soal untuk mengaktifkan tombol kirim.
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </form>

    <script>
        const apiBase = 'http://127.0.0.1:8000/api';
        const apiAuth = 'Bearer ' + @json(session('api_token'));

        let totalSoal = 0;
        let currentTes = null;
        let currentSoal = [];

        document.addEventListener('DOMContentLoaded', function() {
            loadSoalSertifikasi();
        });

        // 1. Render Option
        function renderOption(idSoal, abjad, text) {
            if (!text) return '';
            return `
                <input class="option-input" type="radio" name="q${idSoal}" id="opt-${idSoal}-${abjad}" value="${abjad}">
                <label class="option-label" for="opt-${idSoal}-${abjad}">
                    <span class="w-8 h-8 mr-3 flex-none flex items-center justify-center text-sm font-bold rounded-full border border-gray-300 transition-all duration-300 group-hover:border-blue-400 bg-white">
                        ${abjad}
                    </span>
                    <span class="text-gray-700 text-lg">${text}</span>
                </label>
            `;
        }

        // 2. Logic Interaction
        function attachInputListeners() {
            const inputs = document.querySelectorAll('input.option-input');
            const progressBar = document.querySelector('.custom-progress-fill');
            const progressText = document.getElementById('progress-text');

            function updateProgress() {
                let answered = new Set();
                document.querySelectorAll('input.option-input').forEach(input => {
                    if (input.checked) answered.add(input.name);
                });

                let percent = totalSoal === 0 ? 0 : (answered.size / totalSoal) * 100;
                const roundedPercent = Math.round(percent);

                progressBar.style.width = roundedPercent + '%';
                progressText.innerText = roundedPercent + '%';

                document.querySelectorAll('.quiz-card').forEach(card => {
                    const idSoal = card.id.replace('card-', '');
                    if (document.querySelector(`input[name="q${idSoal}"]:checked`)) {
                        card.classList.add('active');
                    } else {
                        card.classList.remove('active');
                    }
                });

                document.querySelectorAll('input.option-input').forEach(input => {
                    const label = document.querySelector(`label[for="${input.id}"]`);
                    const abjadSpan = label ? label.querySelector('span') : null;
                    if (!abjadSpan) return;

                    if (input.checked) {
                        abjadSpan.className = 'w-8 h-8 mr-3 flex-none flex items-center justify-center text-sm font-bold rounded-full transition-all duration-300 bg-blue-600 text-white shadow-lg border-transparent scale-110';
                    } else {
                        abjadSpan.className = 'w-8 h-8 mr-3 flex-none flex items-center justify-center text-sm font-bold rounded-full border border-gray-300 transition-all duration-300 bg-white text-gray-500';
                    }
                });
            }

            updateProgress();
            inputs.forEach(input => input.addEventListener('change', updateProgress));
            window.examUpdateProgress = updateProgress;
        }

        function clearAnswer(idSoal) {
            const radios = document.getElementsByName('q' + idSoal);
            radios.forEach(radio => radio.checked = false);
            if(window.examUpdateProgress) window.examUpdateProgress();
        }

        // 3. Load Data
        async function loadSoalSertifikasi() {
            // FIX: Mendefinisikan semua variabel DOM di awal agar tidak error
            const container = document.getElementById('daftar-soal-container');
            const submitBox = document.getElementById('tombol-submit-container');
            const courseBox = document.getElementById('course-info-box');
            const courseTitle = document.getElementById('course-title');
            const courseSub = document.getElementById('course-sub');
            const statusMessage = document.getElementById('status-message');

            // Reset UI
            statusMessage.textContent = 'Memuat status ujian...';
            document.getElementById('progress-text').innerText = '0%';
            document.querySelector('.custom-progress-fill').style.width = '0%';

            try {
                const res = await fetch(`${apiBase}/sertifikasi/soal`, {
                    headers: { 'Accept': 'application/json', 'Authorization': apiAuth }
                });
                const json = await res.json();

                if (!res.ok) {
                    container.innerHTML = `
                        <div class="p-6 bg-red-100 text-red-700 rounded-xl border border-red-300 shadow-md">
                            <i class="bi bi-x-octagon-fill me-2"></i> <strong>Gagal memuat data.</strong><br>
                            ${json.message || 'Silakan hubungi admin.'}
                        </div>`;
                    return;
                }

                const data = json.data;
                currentTes = data;
                currentSoal = data.soal || [];
                totalSoal = currentSoal.length;

                // Info Course
                if (data.course) {
                    courseBox.classList.remove('hidden');
                    courseTitle.textContent = `${data.course.bahasa?.nama_bahasa || '-'} — ${data.course.paket?.nama_paket || '-'}`;
                    courseSub.innerHTML = `<span class="le-badge le-badge--brand mr-2">KKM: ${data.kkm || 70}</span> Total: ${totalSoal} Soal`;
                }

                // Cek already taken
                if (data.already_taken && data.hasil) {
                    renderHasil(container, data.hasil);
                    return;
                }

                if (!totalSoal) {
                    container.innerHTML = `<div class="le-alert le-alert--warning"><i class="bi bi-hourglass-split"></i><div>Belum ada soal tersedia.</div></div>`;
                    return;
                }

                // Render Soal
                container.innerHTML = '';
                currentSoal.forEach((soal, index) => {
                    const nomor = index + 1;
                    const htmlSoal = `
                        <div class="quiz-card" id="card-${soal.id_soal}">
                            <div class="flex justify-between items-start mb-4">
                                <h5 class="question-text flex-1">
                                    <span class="text-brand-700 bg-brand-50 px-2.5 py-1 rounded-lg mr-2 text-sm">#${nomor}</span>
                                    ${soal.pertanyaan}
                                </h5>
                            </div>

                            <div class="options-group ps-2">
                                ${renderOption(soal.id_soal, 'A', soal.opsi_a)}
                                ${renderOption(soal.id_soal, 'B', soal.opsi_b)}
                                ${renderOption(soal.id_soal, 'C', soal.opsi_c)}
                                ${renderOption(soal.id_soal, 'D', soal.opsi_d)}
                            </div>

                            <button type="button" class="btn-reset-answer" onclick="clearAnswer(${soal.id_soal})">
                                <i class="bi bi-eraser-fill"></i> Hapus Jawaban
                            </button>
                        </div>
                    `;
                    container.innerHTML += htmlSoal;
                });

                submitBox.classList.remove('hidden');
                attachInputListeners();
                statusMessage.textContent = 'Jawab semua soal. Ujian tidak bisa diulang.';

            } catch (err) {
                console.error(err);
                container.innerHTML = `<div class="le-alert le-alert--danger"><i class="bi bi-wifi-off"></i><div>Koneksi Error: ${err.message}</div></div>`;
            }
        }

        function renderHasil(container, h) {
            const isLulus = h.status === 'Lulus';
            const colorClass = isLulus ? 'text-green-600 bg-green-50 border-green-200' : 'text-red-600 bg-red-50 border-red-200';

            container.innerHTML = `
                <div class="le-card p-8 md:p-10 text-center">
                    <div class="w-24 h-24 mx-auto ${isLulus ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600'} rounded-full flex items-center justify-center mb-6">
                        <i class="bi bi-${isLulus ? 'trophy-fill' : 'emoji-frown-fill'} text-4xl"></i>
                    </div>
                    <h3 class="text-3xl font-black text-slate-800 mb-2">Kamu sudah menyelesaikan ujian ini</h3>
                    <p class="text-slate-500 mb-8">Hasil ujian terakhir pada ${h.tanggal}</p>

                    <div class="inline-block p-6 rounded-2xl border-2 ${colorClass} mb-8 min-w-[200px]">
                        <div class="text-sm font-bold uppercase tracking-widest opacity-70">SKOR AKHIR</div>
                        <div class="text-6xl font-black my-2">${h.skor}</div>
                        <div class="font-bold text-lg px-3 py-1 rounded-full inline-block ${isLulus ? 'bg-green-200' : 'bg-red-200'}">${h.status}</div>
                    </div>

                    <div>
                        <a href="{{ route('dashboard.sertifikasi.sertifikat') }}" class="btn-submit-main px-8 py-3 inline-flex items-center gap-2 rounded-xl text-lg font-bold">
                            <i class="bi bi-file-earmark-pdf-fill"></i> Lihat Sertifikat
                        </a>
                    </div>
                </div>
            `;
            // Sembunyikan sidebar progress
            const sidebar = document.querySelector('.w-full.lg\\:w-1\\/3');
            if(sidebar) sidebar.style.display = 'none';

            const mainCol = document.querySelector('.w-full.lg\\:w-2\\/3');
            if(mainCol) mainCol.classList.remove('lg:w-2/3');
        }

        // 4. Submit
        function submitExam() {
            const checked = document.querySelectorAll('input.option-input:checked');

            if (checked.length < totalSoal) {
                const sisa = totalSoal - checked.length;
                Swal.fire({
                    title: 'Belum Selesai!',
                    text: `Masih ada ${sisa} soal yang belum kamu jawab.`,
                    icon: 'warning',
                    confirmButtonText: 'Lanjutkan',
                    confirmButtonColor: '#2563eb'
                });
                return;
            }

            if (!currentTes) return;

            const answers = [];
            checked.forEach(input => {
                answers.push({
                    id_soal: parseInt(input.name.replace('q', '')),
                    jawaban: input.value
                });
            });

            Swal.fire({
                title: 'Kirim Jawaban?',
                html: "Pastikan semua jawaban sudah benar.<br><strong>Ujian hanya bisa dilakukan 1 kali.</strong>",
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kirim Sekarang',
                cancelButtonText: 'Periksa Lagi',
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#64748b',
                reverseButtons: true
            }).then(result => {
                if (result.isConfirmed) {
                    processSubmission(answers);
                }
            });
        }

        function processSubmission(answers) {
            Swal.fire({
                title: 'Memeriksa Jawaban...',
                text: 'Sistem sedang menghitung skor kamu',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading(),
                background: '#fff',
                customClass: { popup: 'rounded-xl' }
            });

            fetch(`${apiBase}/sertifikasi/${currentTes.kode_tes}/submit`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': apiAuth,
                },
                body: JSON.stringify({
                    answers: answers
                })
            })
            .then(res => res.json().then(data => ({ ok: res.ok, body: data })))
            .then(({ ok, body }) => {
                if (!ok) throw new Error(body.message || 'Gagal mengirim.');

                const d = body.data;
                const isPass = d.status === 'Lulus';

                Swal.fire({
                    title: isPass ? 'LUAR BIASA! 🎉' : 'JANGAN MENYERAH',
                    html: `
                        <div class="mt-2">
                            <div class="text-6xl font-black ${isPass ? 'text-green-500' : 'text-red-500'} mb-2">${d.skor}</div>
                            <div class="text-lg font-bold text-gray-700 mb-4">${d.status}</div>
                            <p class="text-sm text-gray-500">
                                Kamu menjawab benar <strong>${d.benar}</strong> dari ${d.total} soal.<br>
                                (Nilai KKM: ${d.kkm})
                            </p>
                        </div>
                    `,
                    icon: isPass ? 'success' : 'error',
                    confirmButtonText: isPass ? 'Ambil Sertifikat' : 'Kembali',
                    confirmButtonColor: isPass ? '#10b981' : '#334155',
                    allowOutsideClick: false
                }).then(() => {
                    window.location.href = isPass
                        ? "{{ route('dashboard.sertifikasi.sertifikat') }}"
                        : "{{ route('dashboard.sertifikasi') }}";
                });
            })
            .catch(err => {
                Swal.fire('Terjadi Kesalahan', err.message, 'error');
            });
        }
    </script>
@endsection
