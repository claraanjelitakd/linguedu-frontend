@extends('layouts.main')
@section('title', 'Registrasi - LinguEdu')

@section('content')
    <div class="min-h-screen bg-slate-50 py-10 md:py-14 px-4">
        <div class="max-w-5xl mx-auto">

            {{-- HEADER --}}
            <div class="text-center mb-8">
                <p class="le-eyebrow m-0">Daftar akun</p>
                <h1 class="text-3xl md:text-4xl font-extrabold mt-2 mb-2">Gabung ke LinguEdu</h1>
                <p class="text-slate-500 m-0">Ikuti langkah-langkah sederhana untuk mulai belajar bahasa pilihanmu</p>

                <div class="flex justify-center items-center mt-8 gap-2 sm:gap-3">
                    @foreach ([1 => 'Paket', 2 => 'Bahasa', 3 => 'Bayar', 4 => 'Selesai'] as $n => $lbl)
                        <div class="flex flex-col items-center gap-1.5">
                            <div id="circle{{ $n }}"
                                class="w-10 h-10 flex items-center justify-center rounded-full font-extrabold transition {{ $n === 1 ? 'bg-brand-600 text-white' : 'bg-slate-200 text-slate-500' }}">
                                {{ $n }}
                            </div>
                            <span class="text-[11px] font-bold text-slate-500">{{ $lbl }}</span>
                        </div>
                        @if ($n < 4)
                            <div class="w-6 sm:w-12 h-0.5 bg-slate-200 rounded mb-5"></div>
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- CARD WRAPPER --}}
            <div class="le-card p-5 md:p-8">

                {{-- STEP 1: PILIH PAKET (DARI DB) --}}
                <div id="step1">
                    <h2 class="text-xl md:text-2xl font-extrabold text-center mb-2">Langkah 1: Pilih Paket Belajarmu</h2>
                    <p class="text-center text-slate-500 mb-8">Klik salah satu paket untuk lanjut.</p>

                    <div class="grid md:grid-cols-3 gap-5">
                        @foreach ($paket as $row)
                            @php
                                $isFavorite = $row['nama_paket'] === 'Intermediate';
                            @endphp

                            <div class="paket-card relative flex flex-col rounded-2xl p-6 cursor-pointer transition-all border-2 hover:-translate-y-1 hover:shadow-xl
                                {{ $isFavorite ? 'border-brand-500 bg-brand-50' : 'border-slate-200 bg-white hover:border-brand-300' }}"
                                data-id_paket="{{ $row['id'] }}" data-paket="{{ $row['nama_paket'] }}"
                                data-harga="{{ $row['harga'] }}">
                                @if ($isFavorite)
                                    <span class="absolute -top-3 right-5 le-badge" style="background:#4f46e5;color:#fff">
                                        <i class="bi bi-fire"></i> Terfavorit!
                                    </span>
                                @endif

                                <h3 class="text-xl font-extrabold mb-2">{{ $row['nama_paket'] }}</h3>
                                <p class="text-slate-500 text-sm mb-6 flex-1">{{ $row['desc'] }}</p>

                                <div class="flex items-center justify-between">
                                    <span class="text-2xl font-extrabold text-brand-700">Rp{{ number_format($row['harga'], 0, ',', '.') }}</span>
                                    <span class="le-icon-btn" style="width:36px;height:36px"><i class="bi bi-arrow-right"></i></span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- STEP 2: PILIH BAHASA/KURSUS (DARI /api/kursus) --}}
                <div id="step2" class="hidden">
                    <h2 class="text-xl md:text-2xl font-extrabold text-center mb-2">Langkah 2: Pilih Bahasa yang Ingin Dipelajari</h2>
                    <p id="paketSubtitle" class="text-center text-slate-500 mb-8">
                        Pilih bahasa yang tersedia di paket yang kamu pilih
                    </p>

                    <div id="bahasaContainer" class="grid sm:grid-cols-3 gap-5"></div>

                    <div class="flex justify-between mt-8">
                        <button id="backToPaket" class="le-btn le-btn--ghost"><i class="bi bi-arrow-left"></i> Kembali</button>
                    </div>
                </div>

                {{-- STEP 3: FORM DATA & INVOICE --}}
                <div id="step3" class="hidden">
                    <h2 class="text-xl md:text-2xl font-extrabold text-center mb-2">Langkah 3: Isi Data & Lakukan Pembayaran</h2>
                    <p class="text-center text-slate-500 mb-8">
                        Lengkapi identitasmu dan selesaikan pembayaran untuk mengaktifkan akun LinguEdu.
                    </p>

                    <div class="grid gap-6 lg:grid-cols-5">
                        {{-- Invoice --}}
                        <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-extrabold m-0"><i class="bi bi-receipt text-brand-600"></i> Invoice Pembayaran</h3>
                                <span class="le-badge le-badge--warning">Menunggu</span>
                            </div>
                            <dl class="space-y-3 text-sm m-0">
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Nomor Invoice</dt><dd class="m-0 font-bold text-brand-700">#INV-{{ date('ymd') }}{{ rand(100, 999) }}</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Paket</dt><dd id="rekapPaket" class="m-0 font-semibold">-</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Bahasa</dt><dd id="rekapBahasa" class="m-0 font-semibold">-</dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">No. Rekening</dt><dd class="m-0 font-semibold text-right">BCA 1234567890<br><span class="text-xs text-slate-500 font-normal">a/n LinguEdu Academy</span></dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Jatuh Tempo</dt><dd class="m-0 font-semibold">{{ date('d M Y', strtotime('+1 day')) }}</dd></div>
                                <div class="flex justify-between gap-3 pt-3 border-t border-slate-200"><dt class="font-bold text-slate-700">Total Pembayaran</dt><dd id="rekapHarga" class="m-0 font-extrabold text-brand-700 text-lg">-</dd></div>
                            </dl>

                            <div class="text-center mt-5 pt-5 border-t border-slate-200">
                                <p class="text-sm font-semibold text-slate-600 mb-3">Atau bayar cepat via QRIS</p>
                                <div class="bg-white inline-block p-3 rounded-2xl shadow-sm border border-slate-200">
                                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=LinguEduPayment"
                                        alt="QRIS Payment" class="mx-auto w-36 h-36">
                                </div>
                                <p class="text-xs text-slate-500 mt-3 mb-0">
                                    Scan QR menggunakan OVO, DANA, GoPay, ShopeePay atau m-banking lainnya.
                                </p>
                            </div>
                        </div>

                        {{-- Form --}}
                        <form id="registerForm" class="lg:col-span-3">
                            <div class="le-field">
                                <label class="le-label" for="namaField">Nama Lengkap</label>
                                <div class="le-input-group"><i class="bi bi-person"></i>
                                    <input id="namaField" type="text" placeholder="Nama lengkap" class="le-input" required>
                                </div>
                            </div>
                            <div class="le-field">
                                <label class="le-label" for="emailField">Email</label>
                                <div class="le-input-group"><i class="bi bi-envelope"></i>
                                    <input id="emailField" type="email" placeholder="Alamat email aktif" class="le-input" required>
                                </div>
                            </div>
                            <div class="le-field">
                                <label class="le-label" for="passwordField">Password</label>
                                <div class="le-input-group"><i class="bi bi-lock"></i>
                                    <input id="passwordField" type="password" placeholder="Minimal 6 karakter" class="le-input" required>
                                </div>
                            </div>
                            <div class="le-field">
                                <label class="le-label" for="buktiField">Upload Bukti Pembayaran</label>
                                <input id="buktiField" type="file" accept="image/*"
                                    class="block w-full text-sm text-slate-600 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-3
                                      file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-bold
                                      file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100"
                                    required>
                                <p class="le-help">Format JPG/PNG, maks 2 MB</p>
                            </div>

                            <div class="flex flex-col-reverse sm:flex-row justify-between gap-3 mt-6">
                                <button id="backToLang" type="button" class="le-btn le-btn--ghost">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </button>
                                <button id="previewBtn" type="button" disabled class="le-btn le-btn--primary le-btn--lg">
                                    <i class="bi bi-check2-circle"></i> Konfirmasi & Buat Akun
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- STEP 4: SUKSES --}}
                <div id="step4" class="hidden text-center">
                    <div class="flex flex-col items-center py-4">
                        <div class="relative mb-6">
                            <div class="w-24 h-24 grid place-items-center rounded-full bg-emerald-50 text-emerald-600">
                                <i class="bi bi-check-lg" style="font-size: 48px"></i>
                            </div>
                            <span class="absolute -bottom-2 -right-2 le-badge le-badge--success shadow">Verified</span>
                        </div>

                        <h2 class="text-3xl font-extrabold mb-2">Akun Berhasil Dibuat!</h2>
                        <p class="text-slate-500 mb-8">
                            Selamat datang di LinguEdu 🎉 <br>
                            Mulailah perjalanan belajarmu dan raih sertifikat resmi.
                        </p>

                        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-slate-50 p-6 text-left">
                            <h3 class="text-base font-extrabold mb-4">Detail Akun Kamu</h3>
                            <dl class="space-y-2.5 text-sm m-0">
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Nama</dt><dd class="m-0 font-semibold" id="successNama"></dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Paket</dt><dd class="m-0 font-semibold" id="successPaket"></dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Bahasa</dt><dd class="m-0 font-semibold" id="successBahasa"></dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Total Bayar</dt><dd class="m-0 font-semibold" id="successTotal"></dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Tanggal Transaksi</dt><dd class="m-0 font-semibold" id="successTgl"></dd></div>
                                <div class="flex justify-between gap-3"><dt class="text-slate-500">Masa Aktif</dt><dd class="m-0 font-semibold" id="successExpiry"></dd></div>
                            </dl>
                            <div class="mt-5 text-center">
                                <span class="le-badge le-badge--success">Sertifikat Aktif</span>
                            </div>
                        </div>

                        <div class="flex flex-col-reverse sm:flex-row justify-center mt-8 gap-3">
                            <button id="editData" class="le-btn le-btn--ghost"><i class="bi bi-pencil"></i> Edit Data</button>
                            <a href="{{ route('login.perform') }}" class="le-btn le-btn--primary">
                                Ke Halaman Login <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const api = axios.create({
                baseURL: "http://127.0.0.1:8000/api",
                headers: {
                    Accept: "application/json"
                },
            });

            // STEP containers
            const step1 = document.getElementById('step1');
            const step2 = document.getElementById('step2');
            const step3 = document.getElementById('step3');
            const step4 = document.getElementById('step4');
            const steps = [step1, step2, step3, step4];

            // Circles
            const circle1 = document.getElementById('circle1');
            const circle2 = document.getElementById('circle2');
            const circle3 = document.getElementById('circle3');
            const circle4 = document.getElementById('circle4');
            const circles = [circle1, circle2, circle3, circle4];

            const bahasaContainer = document.getElementById('bahasaContainer');
            const rekapPaket = document.getElementById('rekapPaket');
            const rekapBahasa = document.getElementById('rekapBahasa');
            const rekapHarga = document.getElementById('rekapHarga');

            const namaField = document.getElementById('namaField');
            const emailField = document.getElementById('emailField');
            const passwordField = document.getElementById('passwordField');
            const buktiField = document.getElementById('buktiField');
            const previewBtn = document.getElementById('previewBtn');

            const successNama = document.getElementById('successNama');
            const successPaket = document.getElementById('successPaket');
            const successBahasa = document.getElementById('successBahasa');
            const successExpiry = document.getElementById('successExpiry');
            const successTotal = document.getElementById('successTotal');
            const successTgl = document.getElementById('successTgl');


            const backToPaketBtn = document.getElementById('backToPaket');
            const backToLangBtn = document.getElementById('backToLang');
            const editDataBtn = document.getElementById('editData');

            // Pilihan dari halaman utama, contoh: /register?bahasa=jepang atau /register?paket=2
            const params = new URLSearchParams(location.search);
            let bahasaAwal = (params.get('bahasa') || '').toLowerCase();

            // STATE
            let selectedPaketId = null;
            let selectedPaketName = null;
            let selectedPaketHarga = 0;
            let selectedBahasaId = null;
            let selectedBahasaName = null;

            function goToStep(n) {
                steps.forEach((s, i) => s.classList.toggle('hidden', i !== n));
                circles.forEach((c, i) => {
                    if (i <= n) {
                        c.classList.add('bg-brand-600', 'text-white');
                        c.classList.remove('bg-slate-200', 'text-slate-500');
                    } else {
                        c.classList.add('bg-slate-200', 'text-slate-500');
                        c.classList.remove('bg-brand-600', 'text-white');
                    }
                });
            }

            // STEP 1: pilih paket (kartu Blade)
            document.querySelectorAll('.paket-card').forEach(card => {
                card.addEventListener('click', async () => {
                    selectedPaketId = card.dataset.id_paket;
                    selectedPaketName = card.dataset.paket;
                    selectedPaketHarga = Number(card.dataset.harga || 0);

                    // Set rekap paket & harga di invoice dulu
                    rekapPaket.textContent = selectedPaketName;
                    rekapHarga.textContent =
                        'Rp' + selectedPaketHarga.toLocaleString('id-ID');

                    // Load semua bahasa
                    await loadBahasa();
                    goToStep(1); // pindah ke Step 2

                    // Bahasa sudah dipilih di halaman utama: langsung ke langkah berikutnya, sekali saja
                    if (bahasaAwal) {
                        [...bahasaContainer.children].find(el => el.textContent.toLowerCase().includes('bahasa ' + bahasaAwal))?.click();
                        bahasaAwal = '';
                    }
                });
            });

            // STEP 2: ambil bahasa dari /api/bahasa (tidak tergantung paket)
            async function loadBahasa() {
                bahasaContainer.innerHTML =
                    '<p class="sm:col-span-3 le-empty">Memuat daftar bahasa...</p>';

                try {
                    const res = await api.get('/bahasa');
                    const list = res.data.data || [];

                    bahasaContainer.innerHTML = '';

                    if (!list.length) {
                        bahasaContainer.innerHTML =
                            '<p class="sm:col-span-3 le-empty">Belum ada data bahasa.</p>';
                        return;
                    }

                    list.forEach(bahasa => {
                        const div = document.createElement('div');
                        div.className =
                            'le-card le-card--hover p-6 cursor-pointer border-2 hover:border-brand-400';

                        div.innerHTML = `
                            <span class="le-stat__icon le-tint-brand"><i class="bi bi-translate"></i></span>
                            <h3 class="text-lg font-extrabold mt-4 mb-1">${bahasa.nama_bahasa}</h3>
                            <p class="text-slate-500 text-sm m-0">${bahasa.desc || ''}</p>
                        `;

                        div.addEventListener('click', () => {
                            selectedBahasaId = bahasa.id;
                            selectedBahasaName = bahasa.nama_bahasa;

                            rekapBahasa.textContent = selectedBahasaName;

                            goToStep(2); // ke Step 3 (form + invoice)
                            validateForm();
                        });

                        bahasaContainer.appendChild(div);
                    });
                } catch (error) {
                    console.error(error);
                    bahasaContainer.innerHTML =
                        '<div class="sm:col-span-3 le-alert le-alert--danger"><i class="bi bi-wifi-off"></i><div>Gagal memuat data bahasa dari server.</div></div>';
                }
            }

            // tombol kembali
            backToPaketBtn?.addEventListener('click', () => goToStep(0));
            backToLangBtn?.addEventListener('click', () => goToStep(1));
            editDataBtn?.addEventListener('click', () => goToStep(2));

            // validasi form step 3
            ['namaField', 'emailField', 'passwordField', 'buktiField'].forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                el.addEventListener('input', validateForm);
                el.addEventListener('change', validateForm);
            });

            function validateForm() {
                const allFilled = [
                    namaField.value.trim(),
                    emailField.value.trim(),
                    passwordField.value.trim(),
                    buktiField.value
                ].every(v => v && v !== "");

                // Harus sudah pilih paket & bahasa juga
                previewBtn.disabled = !(
                    allFilled &&
                    selectedPaketId &&
                    selectedBahasaId
                );
            }

            // STEP 3: kirim ke /api/registrasi dengan id_paket + id_bahasa
            previewBtn.addEventListener('click', async () => {
                if (!selectedPaketId || !selectedBahasaId) {
                    alert('Silakan pilih paket dan bahasa terlebih dahulu.');
                    return;
                }

                try {
                    const formData = new FormData();
                    formData.append('name', namaField.value);
                    formData.append('email', emailField.value);
                    formData.append('password', passwordField.value);
                    formData.append('id_paket', selectedPaketId);
                    formData.append('id_bahasa', selectedBahasaId);
                    formData.append('metode_bayar', 'Transfer BCA');

                    const buktiFile = buktiField.files[0];
                    if (buktiFile) {
                        formData.append('bukti_byr', buktiFile);
                    }

                    const res = await api.post('/registrasi', formData, {
                        headers: {
                            'Content-Type': 'multipart/form-data'
                        }
                    });

                    const data = res.data;

                    successNama.textContent = data.user.name;
                    successPaket.textContent = data.kursus.paket.nama_paket;
                    successBahasa.textContent = data.kursus.bahasa.nama_bahasa;

                    // ⬇️ Tambahan: total bayar
                    if (successTotal) {
                        const total = Number(data.registrasi.total_byr || 0);
                        successTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
                    }

                    // ⬇️ Tambahan: tanggal transaksi (ambil dari backend)
                    if (successTgl && data.registrasi.tgl_trans) {
                        const tgl = new Date(data.registrasi.tgl_trans);
                        successTgl.textContent = tgl.toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: 'long',
                            year: 'numeric',
                        });
                    }

                    // Expiry masih pakai +1 tahun (boleh tetap)
                    const expiry = new Date();
                    expiry.setFullYear(expiry.getFullYear() + 1);
                    successExpiry.textContent = expiry.toLocaleDateString('id-ID', {
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });

                    goToStep(3);; // Step 4 sukses
                } catch (error) {
                    console.error(error);
                    const msg = error.response?.data?.message || 'Terjadi kesalahan saat registrasi.';
                    alert(msg);
                }
            });

            goToStep(0);
            [...document.querySelectorAll('.paket-card')].find(c => c.dataset.id_paket === params.get('paket'))?.click();
        });
    </script>
@endpush
