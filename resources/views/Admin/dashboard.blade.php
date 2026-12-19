@extends('layouts.admin')


@section('title', 'Dashboard Admin')

@section('content')
    {{-- HEADER --}}
    <div class="le-page-head">
        <div>
            <h1>Dashboard LinguEdu</h1>
            <p>Ringkasan member, paket, dan bahasa terpopuler.</p>
        </div>
        <div class="le-badge" style="background:#fff;border:1px solid #e8ecf4;padding:8px 14px">
            <i class="bi bi-clock text-brand-600"></i> <span id="clock"></span>
        </div>
    </div>

    {{-- NOTIFIKASI VERIFIKASI AKUN (diisi via API) --}}
    <div id="pendingBox" class="hidden le-alert le-alert--warning mb-6 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div><strong id="pendingCount">0</strong> akun member menunggu verifikasi!</div>
        </div>
        <a href="{{ route('admin.users') }}" class="le-btn le-btn--sm" style="background:#fff;color:#92400e;border:1px solid #fde68a">
            Lihat daftar user <i class="bi bi-arrow-right"></i>
        </a>
    </div>

    {{-- STAT KECIL DI ATAS --}}
    <div class="grid grid-cols-2 xl:grid-cols-3 gap-3 md:gap-4 mb-6">
        <div class="le-card le-stat">
            <span class="le-stat__icon le-tint-brand"><i class="bi bi-people-fill"></i></span>
            <div>
                <p class="le-stat__label">Total Member</p>
                <p id="statTotalMember" class="le-stat__value">0</p>
            </div>
        </div>

        <div class="le-card le-stat">
            <span class="le-stat__icon le-tint-green"><i class="bi bi-person-plus-fill"></i></span>
            <div>
                <p class="le-stat__label">Member Baru (7 Hari)</p>
                <p id="statNewMember" class="le-stat__value">0</p>
            </div>
        </div>

        <div class="le-card le-stat col-span-2 xl:col-span-1" style="flex-direction:row;align-items:center">
            <span class="le-stat__icon le-tint-violet"><i class="bi bi-lightning-charge-fill"></i></span>
            <div>
                <p class="le-stat__label">Info Singkat</p>
                <p id="statInfo" class="text-sm font-bold text-slate-800 m-0">Memuat statistik...</p>
            </div>
        </div>
    </div>

    {{-- GRAFIK STATISTIK --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-5 mb-6">
        <div class="le-card le-card__body">
            <h2 class="le-card__title">Distribusi Member per Paket</h2>
            <p class="le-card__sub mb-4">Registrasi per paket (Basic / Intermediate / Advance, dll).</p>
            <div class="h-60"><canvas id="chartPaket"></canvas></div>
        </div>

        <div class="le-card le-card__body">
            <h2 class="le-card__title">Distribusi Member per Bahasa</h2>
            <p class="le-card__sub mb-4">Jumlah member tiap bahasa (Inggris, Jepang, Korea, dll).</p>
            <div class="h-60"><canvas id="chartBahasa"></canvas></div>
        </div>

        <div class="le-card le-card__body lg:col-span-2 xl:col-span-1">
            <h2 class="le-card__title">Kombinasi Kursus (Bahasa + Paket)</h2>
            <p class="le-card__sub mb-4">Contoh label: "Inggris - Basic", "Jepang - Intensive", dll.</p>
            <div class="h-60"><canvas id="chartKursus"></canvas></div>
        </div>
    </div>

    {{-- MENU PENGATURAN --}}
    <div class="le-card le-card__body">
        <h2 class="le-card__title">Menu Pengaturan</h2>
        <p class="le-card__sub mb-4">Pintasan ke semua halaman pengelolaan.</p>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
                <a href="{{ route('admin.users') }}" class="flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 hover:border-brand-200 hover:bg-brand-50/40 transition">
                    <span class="le-stat__icon le-tint-brand"><i class="bi bi-people-fill"></i></span>
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold text-slate-900 m-0">Manajemen User</h3>
                        <p class="text-xs text-slate-500 m-0">Kelola data member & admin.</p>
                    </div>
                    <i class="bi bi-chevron-right ml-auto text-slate-300"></i>
                </a>
                <a href="{{ route('admin.paket') }}" class="flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 hover:border-brand-200 hover:bg-brand-50/40 transition">
                    <span class="le-stat__icon le-tint-green"><i class="bi bi-box-seam-fill"></i></span>
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold text-slate-900 m-0">Setting Paket</h3>
                        <p class="text-xs text-slate-500 m-0">Atur paket langganan & harga.</p>
                    </div>
                    <i class="bi bi-chevron-right ml-auto text-slate-300"></i>
                </a>
                <a href="{{ route('admin.bahasa') }}" class="flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 hover:border-brand-200 hover:bg-brand-50/40 transition">
                    <span class="le-stat__icon le-tint-teal"><i class="bi bi-translate"></i></span>
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold text-slate-900 m-0">Setting Bahasa</h3>
                        <p class="text-xs text-slate-500 m-0">Atur bahasa yang tersedia.</p>
                    </div>
                    <i class="bi bi-chevron-right ml-auto text-slate-300"></i>
                </a>
                <a href="{{ route('admin.materi') }}" class="flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 hover:border-brand-200 hover:bg-brand-50/40 transition">
                    <span class="le-stat__icon le-tint-amber"><i class="bi bi-collection-play-fill"></i></span>
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold text-slate-900 m-0">Setting Materi</h3>
                        <p class="text-xs text-slate-500 m-0">Kelola materi pembelajaran.</p>
                    </div>
                    <i class="bi bi-chevron-right ml-auto text-slate-300"></i>
                </a>
                <a href="{{ route('admin.teori') }}" class="flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 hover:border-brand-200 hover:bg-brand-50/40 transition">
                    <span class="le-stat__icon le-tint-sky"><i class="bi bi-book-fill"></i></span>
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold text-slate-900 m-0">Pengaturan Teori</h3>
                        <p class="text-xs text-slate-500 m-0">Kelola data Teori setiap Materi.</p>
                    </div>
                    <i class="bi bi-chevron-right ml-auto text-slate-300"></i>
                </a>
                <a href="{{ route('admin.kuis') }}" class="flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 hover:border-brand-200 hover:bg-brand-50/40 transition">
                    <span class="le-stat__icon le-tint-violet"><i class="bi bi-patch-question-fill"></i></span>
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold text-slate-900 m-0">Setting Kuis</h3>
                        <p class="text-xs text-slate-500 m-0">Atur soal kuis & evaluasi materi.</p>
                    </div>
                    <i class="bi bi-chevron-right ml-auto text-slate-300"></i>
                </a>
                <a href="{{ route('admin.sertifikasi') }}" class="flex items-center gap-4 rounded-2xl border border-slate-200/80 p-4 hover:border-brand-200 hover:bg-brand-50/40 transition">
                    <span class="le-stat__icon le-tint-rose"><i class="bi bi-award-fill"></i></span>
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold text-slate-900 m-0">Setting Uji Sertifikasi</h3>
                        <p class="text-xs text-slate-500 m-0">Konfigurasi soal uji sertifikasi.</p>
                    </div>
                    <i class="bi bi-chevron-right ml-auto text-slate-300"></i>
                </a>
        </div>
    </div>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // ===============================
        //  INSTANCE AXIOS KHUSUS API
        // ===============================
        const api = axios.create({
            baseURL: 'http://127.0.0.1:8000/api', // sama seperti halaman admin lain
            headers: {
                Accept: 'application/json',
                Authorization: 'Bearer ' + @json(session('api_token')),
            },
        });

        // ===============================
        //  JAM REALTIME
        // ===============================
        function updateClock() {
            const now = new Date();
            const options = {
                weekday: 'long',
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('clock').textContent =
                now.toLocaleDateString('id-ID', options);
        }
        setInterval(updateClock, 1000);
        updateClock();

        // ===============================
        //  DASHBOARD DATA DARI API
        // ===============================
        let chartPaket = null;
        let chartBahasa = null;
        let chartKursus = null;

        async function loadDashboardSummary() {
            try {
                // ⚠️ PENTING: pakai instance `api`, dan pathnya TANPA /api lagi
                const res = await api.get('/admin/dashboard/summary');
                const data = res.data;

                // --- NOTIFIKASI PENDING ---
                const pendingCount = data.pending_verifications ?? 0;
                const pendingBox = document.getElementById('pendingBox');
                const pendingCountEl = document.getElementById('pendingCount');

                pendingCountEl.textContent = pendingCount;
                if (pendingCount > 0) {
                    pendingBox.classList.remove('hidden');
                } else {
                    pendingBox.classList.add('hidden');
                }

                // --- STAT KECIL ---
                document.getElementById('statTotalMember').textContent =
                    data.total_members ?? 0;
                document.getElementById('statNewMember').textContent =
                    data.new_members_this_week ?? 0;

                const infoEl = document.getElementById('statInfo');
                const topBahasa = (data.bahasa?.labels?.[0]) || '-';
                const topPaket = (data.paket?.labels?.[0]) || '-';
                infoEl.textContent = `Bahasa terpopuler: ${topBahasa}, Paket terbanyak: ${topPaket}.`;

                // --- GRAFIK ---
                renderChartPaket(data.paket?.labels || [], data.paket?.data || []);
                renderChartBahasa(data.bahasa?.labels || [], data.bahasa?.data || []);
                renderChartKursus(data.kursus?.labels || [], data.kursus?.data || []);

            } catch (e) {
                console.error('Dashboard error:', e.response?.status, e.response?.data ?? e);
                alert(e.response?.data?.message || 'Gagal memuat data dashboard');
            }
        }

        // ===============================
        //  RENDER CHART (tetap sama)
        // ===============================
        function renderChartPaket(labels, values) {
            const ctx = document.getElementById('chartPaket').getContext('2d');
            if (chartPaket) chartPaket.destroy();

            chartPaket = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: labels,
                    datasets: [{
                        data: values,
                        backgroundColor: [
                            '#4f46e5', '#22c55e', '#f59e0b',
                            '#a855f7', '#0ea5e9', '#ef4444'
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        function renderChartBahasa(labels, values) {
            const ctx = document.getElementById('chartBahasa').getContext('2d');
            if (chartBahasa) chartBahasa.destroy();

            chartBahasa = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Member',
                        data: values,
                        backgroundColor: '#22c55e',
                        borderRadius: 8,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        function renderChartKursus(labels, values) {
            const ctx = document.getElementById('chartKursus').getContext('2d');
            if (chartKursus) chartKursus.destroy();

            chartKursus = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Jumlah Registrasi',
                        data: values,
                        backgroundColor: '#6366f1',
                        borderRadius: 8,
                        maxBarThickness: 28
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    indexAxis: 'y',
                    scales: {
                        x: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // Tampilan chart: font & warna mengikuti design system
        Chart.defaults.font.family = "'Plus Jakarta Sans', system-ui, sans-serif";
        Chart.defaults.color = '#64748b';
        Chart.defaults.plugins.legend.labels.usePointStyle = true;
        Chart.defaults.plugins.legend.labels.boxWidth = 8;
        Chart.defaults.plugins.legend.labels.boxHeight = 8;

        // INIT
        document.addEventListener('DOMContentLoaded', loadDashboardSummary);
    </script>
@endsection
