@extends('member.dashboard.main')

@section('title', 'Kuis Pembelajaran')
@section('page_title', 'Kuis')

@section('style')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .quiz-card { background: #fff; border: 1px solid #e8ecf4; border-radius: 18px; padding: 22px; box-shadow: 0 1px 2px rgba(15,23,42,.04); transition: border-color .2s, box-shadow .2s; }
        .quiz-card.active { border-color: #c7d2fe; box-shadow: 0 0 0 4px rgba(99,102,241,.08); }
        .question-text { font-size: 16px; font-weight: 800; color: #0f172a; margin: 0 0 14px; line-height: 1.5; }
        .options-group { display: grid; gap: 10px; }
        @media (min-width: 640px) { .options-group { grid-template-columns: 1fr 1fr; } }
        .option-input { position: absolute; opacity: 0; pointer-events: none; }
        .option-label { display: flex; align-items: center; gap: 12px; padding: 13px 14px; border: 1.5px solid #e2e8f0; border-radius: 14px; cursor: pointer; font-weight: 600; font-size: 14px; color: #334155; background: #fff; transition: all .15s; }
        .option-label::before { content: ''; width: 18px; height: 18px; border-radius: 999px; border: 2px solid #cbd5e1; flex: none; transition: all .15s; }
        .option-label:hover { border-color: #a5b4fc; background: #f8f9ff; }
        .option-input:checked + .option-label { border-color: #4f46e5; background: #eef2ff; color: #3730a3; }
        .option-input:checked + .option-label::before { border-color: #4f46e5; background: #4f46e5; box-shadow: inset 0 0 0 3px #fff; }
        .option-input:focus-visible + .option-label { outline: 3px solid rgba(99,102,241,.35); outline-offset: 2px; }
        .progress-text-big { font-size: 40px; font-weight: 800; color: #0f172a; line-height: 1; }
        .custom-progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #6366f1, #8b5cf6); transition: width .3s; }
        .le-spinner { width: 36px; height: 36px; border-radius: 999px; border: 4px solid #e0e7ff; border-top-color: #4f46e5; animation: le-spin 1s linear infinite; margin: 0 auto; }
        @keyframes le-spin { to { transform: rotate(360deg); } }
    </style>
@endsection

@section('content')
    @include('member.dashboard.partials.lesson-steps', ['active' => 3, 'slug' => $slug])

    {{-- HEADER --}}
    <div class="le-page-head">
        <div>
            <span class="le-badge le-badge--brand"><i class="bi bi-patch-check-fill"></i> Mode Ujian</span>
            <h1 class="mt-3" id="judul-kuis">Sedang memuat soal...</h1>
            <p>Jawab pertanyaan berikut untuk menguji pemahamanmu. Nilai lulus minimal 60.</p>
        </div>
    </div>

    <form id="quizForm">
        <div class="grid gap-6 lg:grid-cols-3">

            {{-- SOAL --}}
            <div class="lg:col-span-2 order-2 lg:order-1">
                <div class="space-y-4" id="daftar-soal-container">
                    <div class="le-card kiko-wait" role="status">
                        @include('partials.mascot', ['class' => 'kiko--hop'])
                        <p class="kiko-loader__label">MEMUAT SOAL...</p>
                        <p class="kiko-fact" data-kiko-fact></p>
                    </div>
                </div>

                {{-- TOMBOL SUBMIT --}}
                <div class="pt-6 hidden" id="tombol-submit-container">
                    <button type="button" onclick="submitQuiz()" class="le-btn le-btn--primary le-btn--lg le-btn--block">
                        <i class="bi bi-send-check-fill"></i>
                        <span>Kirim Jawaban Final</span>
                    </button>
                </div>
            </div>

            {{-- STATUS --}}
            <div class="order-1 lg:order-2">
                <div class="lg:sticky lg:top-24 le-card le-card__body">
                    <div class="flex items-center justify-between lg:block lg:text-center">
                        <div>
                            <p class="le-eyebrow m-0">Status Pengerjaan</p>
                            <p class="text-sm text-slate-500 mt-1 mb-0 hidden lg:block">Soal yang sudah dijawab</p>
                        </div>
                        <span id="progress-text" class="progress-text-big lg:block lg:my-4">0%</span>
                    </div>
                    <div class="custom-progress-track w-full bg-slate-100 rounded-full h-3 mt-3 lg:mt-0 overflow-hidden">
                        <div class="custom-progress-fill" style="width: 0%"></div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script>
        let totalSoal = 0;
        let idKuisSaatIni = null;

        const currentUserId = {{ auth()->id() ?? 'null' }};
        const apiAuth = 'Bearer ' + @json(session('api_token'));

        document.addEventListener('DOMContentLoaded', function() {
            const slug = "{{ $slug }}";
            const apiUrl = `http://127.0.0.1:8000/api/kuis/${slug}`;

            fetch(apiUrl, { headers: { 'Accept': 'application/json', 'Authorization': apiAuth } })
                .then(res => {
                    if(!res.ok) throw new Error("Kuis belum tersedia");
                    return res.json();
                })
                .then(response => {
                    const data = response.data;
                    const listSoal = data.soal;

                    idKuisSaatIni = data.kuis_info.id_kuis;

                    document.getElementById('judul-kuis').innerText = "Kuis: " + data.materi.judul;
                    const container = document.getElementById('daftar-soal-container');
                    container.innerHTML = '';

                    totalSoal = listSoal.length;

                    if (totalSoal === 0) {
                        container.innerHTML = `<div class="le-alert le-alert--warning"><i class="bi bi-exclamation-triangle-fill"></i><div>Soal kosong.</div></div>`;
                        return;
                    }

                    listSoal.forEach((soal, index) => {
                        const nomor = index + 1;
                        const htmlSoal = `
                            <div class="quiz-card" id="card-${soal.id_soal_kuis}">
                                <h5 class="question-text">${nomor}. ${soal.pertanyaan}</h5>
                                <div class="options-group">
                                    ${renderOption(soal.id_soal_kuis, 'A', soal.opsi_a)}
                                    ${renderOption(soal.id_soal_kuis, 'B', soal.opsi_b)}
                                    ${renderOption(soal.id_soal_kuis, 'C', soal.opsi_c)}
                                    ${renderOption(soal.id_soal_kuis, 'D', soal.opsi_d)}
                                </div>
                            </div>
                        `;
                        container.innerHTML += htmlSoal;
                    });

                    document.getElementById('tombol-submit-container').classList.remove('hidden');
                    attachInputListeners();
                })
                .catch(err => {
                    document.getElementById('daftar-soal-container').innerHTML = `<div class="le-alert le-alert--danger"><i class="bi bi-exclamation-circle-fill"></i><div>${err.message}</div></div>`;
                });
        });

        function renderOption(idSoal, abjad, text) {
            if(!text) return '';
            return `
                <input class="option-input" type="radio" name="q${idSoal}" id="opt-${idSoal}-${abjad}" value="${abjad}">
                <label class="option-label" for="opt-${idSoal}-${abjad}">${text}</label>
            `;
        }

        function attachInputListeners() {
            const inputs = document.querySelectorAll('input.option-input');
            const progressBar = document.querySelector('.custom-progress-fill');
            const progressText = document.getElementById('progress-text');

            function updateProgress() {
                let answered = new Set();
                inputs.forEach(input => { if (input.checked) answered.add(input.name); });
                let percent = (answered.size / totalSoal) * 100;
                progressBar.style.width = percent + '%';
                progressText.innerText = Math.round(percent) + '%';

                document.querySelectorAll('.quiz-card').forEach(card => {
                    if(card.querySelector('input:checked')) card.classList.add('active');
                    else card.classList.remove('active');
                });
            }
            inputs.forEach(input => input.addEventListener('change', updateProgress));
        }

        // --- LOGIKA SUBMIT KE DATABASE ---
        function submitQuiz() {
            const inputs = document.querySelectorAll('input.option-input:checked');

            if(inputs.length < totalSoal) {
                Swal.fire('Ups!', 'Jawab semua soal dulu ya!', 'warning');
                return;
            }

            if (!currentUserId) {
                Swal.fire({
                    title: 'Akses Ditolak',
                    text: 'Sistem tidak mengenali Anda. Silakan login ulang.',
                    icon: 'warning',
                    confirmButtonText: 'Login Dulu',
                    confirmButtonColor: '#4f46e5'
                }).then(() => {
                    window.location.href = "{{ route('login') }}";
                });
                return;
            }

            const answers = [];
            inputs.forEach(input => {
                const idSoal = input.name.replace('q', '');
                answers.push({
                    id_soal_kuis: parseInt(idSoal),
                    jawaban: input.value
                });
            });

            const payload = {
                answers: answers
            };

            Swal.fire({
                title: 'Sedang Mengirim...',
                text: 'Mohon tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(`http://127.0.0.1:8000/api/kuis/${idKuisSaatIni}/submit`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'Authorization': apiAuth
                },
                body: JSON.stringify(payload)
            })
            .then(res => res.json())
            .then(response => {
                if(response.error) throw new Error(response.error);

                const data = response.data;
                const skor = data.skor;
                const status = data.status;

                let icon = skor >= 60 ? 'success' : 'error';
                let pesan = skor >= 60 ? 'Selamat! Kamu Lulus 🎉' : 'Jangan menyerah, coba lagi! 💪';

                Swal.fire({
                    title: `Nilai Kamu: ${skor}`,
                    html: `
                        <h3 class="text-2xl font-bold mb-2">${status}</h3>
                        <p>${pesan}</p>
                        <p class="text-sm text-gray-500 mt-2">Benar ${data.benar} dari ${data.total} soal</p>
                    `,
                    icon: icon,
                    confirmButtonText: 'Kembali ke Materi', // Teks tombol sudah benar
                    confirmButtonColor: '#4f46e5'
                }).then(() => {
                    // ✅ REVISI DISINI: Balik ke Dashboard Materi
                    window.location.href = "{{ route('dashboard.materi') }}";
                });
            })
            .catch(err => {
                console.error(err);
                Swal.fire('Error', 'Gagal menyimpan nilai: ' + err.message, 'error');
            });
        }
    </script>
@endsection
