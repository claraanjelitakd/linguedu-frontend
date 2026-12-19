@extends('layouts.admin')
@section('title', 'Manajemen Paket')

@section('content')
    <div class="le-admin-page">

        {{-- HEADER --}}
        <div class="le-page-head">
            <h1>Manajemen Paket Belajar</h1>

            <button onclick="openAddModal()"
                class="le-btn le-btn--primary">
                <i class="bi bi-plus-lg"></i> Tambah Paket
            </button>
        </div>

        {{-- TABEL DATA --}}
        <div class="le-card le-table-wrap">
            <table class="le-table">
                <thead>
                    <tr>
                        <th class="text-left w-1/5">Nama Paket</th>
                        <th class="text-left w-2/5">Fitur / Desc</th>
                        <th class="text-center w-1/5">Harga</th>
                        <th class="text-center w-1/5">Aksi</th>
                    </tr>
                </thead>

                <tbody id="paketList">
                    {{-- diisi via JS --}}
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===================== MODAL TAMBAH ===================== --}}
    <div id="addModal"
        class="le-modal-backdrop hidden">

        <div class="le-modal">
            <h2 class="text-xl font-extrabold mb-5">Tambah Paket</h2>

            <div class="mb-4">
                <label class="le-label">Nama Paket</label>
                <input id="addNama" type="text" class="le-input mt-1" placeholder="Contoh: Basic">
            </div>

            <div class="mb-4">
                <label class="le-label">Harga (Rp)</label>
                <input id="addHarga" type="number" class="le-input mt-1" min="0">
            </div>

            <div class="mb-4">
                <label class="le-label">Fitur Paket (1 baris = 1 poin)</label>
                <textarea id="addFitur" class="le-input mt-1" rows="4"
                    placeholder="Akses 1 bulan&#10;Materi dasar&#10;Grup diskusi"></textarea>
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <button onclick="closeAddModal()"
                    class="le-btn le-btn--ghost">Batal</button>

                <button onclick="saveAdd()"
                    class="le-btn le-btn--primary">Simpan</button>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL EDIT ===================== --}}
    <div id="editModal"
        class="le-modal-backdrop hidden">

        <div class="le-modal">

            <h2 class="text-xl font-extrabold mb-5">Edit Paket</h2>

            <input type="hidden" id="editIndex">

            <div class="mb-4">
                <label class="le-label">Nama Paket</label>
                <input id="editNama" type="text" class="le-input mt-1">
            </div>

            <div class="mb-4">
                <label class="le-label">Harga (Rp)</label>
                <input id="editHarga" type="number" class="le-input mt-1" min="0">
            </div>

            <div class="mb-4">
                <label class="le-label">Fitur Paket (1 baris = 1 poin)</label>
                <textarea id="editFitur" class="le-input mt-1" rows="4"></textarea>
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <button onclick="closeEditModal()"
                    class="le-btn le-btn--ghost">Batal</button>

                <button onclick="saveEdit()"
                    class="le-btn le-btn--primary">Update</button>
            </div>
        </div>
    </div>

    {{-- ===================== MODAL DELETE ===================== --}}
    <div id="deleteModal"
        class="le-modal-backdrop hidden">

        <div class="le-modal text-center" style="max-width:420px">

            <h2 class="text-lg font-extrabold mt-1 mb-2">Hapus Paket Ini?</h2>
            <p class="text-sm text-slate-600 mb-4">Data tidak bisa dikembalikan setelah dihapus.</p>

            <input type="hidden" id="deleteIndex">

            <div class="flex justify-center mt-2">
                <button onclick="closeDeleteModal()"
                    class="le-btn le-btn--ghost">Batal</button>

                <button onclick="confirmDelete()"
                    class="le-btn le-btn--danger">Hapus</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script>
        const api = axios.create({
            baseURL: 'http://127.0.0.1:8000/api',
            headers: {
                Accept: 'application/json',
                Authorization: 'Bearer ' + @json(session('api_token')),
            },
        });

        let pakets = []; // diisi dari API

        // =========================
        //  LOAD & RENDER TABEL
        // =========================
        async function loadPaket() {
            try {
                const res = await api.get('/admin/paket');
                pakets = Array.isArray(res.data.data) ? res.data.data : res.data;
                renderTable();
            } catch (error) {
                console.error(error);
                alert('Gagal memuat data paket');
            }
        }

        function renderTable() {
            const list = document.getElementById('paketList');
            list.innerHTML = '';

            if (!pakets.length) {
                list.innerHTML = `
                    <tr>
                        <td colspan="4" class="p-6 text-center text-slate-400 text-sm">
                            Belum ada data paket.
                        </td>
                    </tr>`;
                return;
            }

            pakets.forEach((p, i) => {
                const fitur = (p.desc || '').split('\n').filter(f => f.trim() !== '');

                list.innerHTML += `
                    <tr >
                        <td class="p-4 font-semibold text-slate-800">${p.nama_paket}</td>

                        <td class="p-4 align-top">
                            ${fitur.length
                                ? `<ul class="list-disc ml-4 text-slate-600 text-sm">
                                        ${fitur.map(f => `<li>${f}</li>`).join('')}
                                   </ul>`
                                : '<span class="text-xs text-slate-400">Tidak ada Desc</span>'}
                        </td>

                        <td class="p-4 text-center font-bold text-sm">
                            Rp ${Number(p.harga).toLocaleString('id-ID')}
                        </td>

                        <td class="p-4 text-center space-x-2">
                            <button onclick="openEditModal(${i})"
                                class="le-btn le-btn--warning-soft le-btn--icon"
                                title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <button onclick="openDeleteModal(${i})"
                                class="le-btn le-btn--danger-soft le-btn--icon"
                                title="Hapus">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        }

        // =========================
        //  MODAL ADD
        // =========================
        function openAddModal() {
            document.getElementById('addNama').value = '';
            document.getElementById('addHarga').value = '';
            document.getElementById('addFitur').value = '';

            const m = document.getElementById('addModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        async function saveAdd() {
            const nama = document.getElementById('addNama').value.trim();
            const harga = document.getElementById('addHarga').value;
            const fiturText = document.getElementById('addFitur').value;

            if (!nama || !harga) {
                alert('Nama paket dan harga wajib diisi');
                return;
            }

            try {
                await api.post('/admin/paket', {
                    nama_paket: nama,
                    harga: harga,
                    desc: fiturText,
                });

                closeAddModal();
                await loadPaket();
            } catch (error) {
                console.error(error);
                alert(error.response?.data?.message || 'Gagal menyimpan paket');
            }
        }

        // =========================
        //  MODAL EDIT
        // =========================
        function openEditModal(index) {
            const p = pakets[index];

            document.getElementById('editIndex').value = index;
            document.getElementById('editNama').value = p.nama_paket;
            document.getElementById('editHarga').value = p.harga;
            document.getElementById('editFitur').value = p.desc || '';

            const m = document.getElementById('editModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        async function saveEdit() {
            const index = document.getElementById('editIndex').value;
            const paket = pakets[index];

            const nama = document.getElementById('editNama').value.trim();
            const harga = document.getElementById('editHarga').value;
            const fiturText = document.getElementById('editFitur').value;

            if (!nama || !harga) {
                alert('Nama paket dan harga wajib diisi');
                return;
            }

            try {
                await api.put(`/admin/paket/${paket.id}`, {
                    nama_paket: nama,
                    harga: harga,
                    desc: fiturText,
                });

                closeEditModal();
                await loadPaket();
            } catch (error) {
                console.error(error);
                alert(error.response?.data?.message || 'Gagal mengupdate paket');
            }
        }

        // =========================
        //  MODAL DELETE
        // =========================
        function openDeleteModal(index) {
            document.getElementById('deleteIndex').value = index;

            const m = document.getElementById('deleteModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
        }

        async function confirmDelete() {
            const index = document.getElementById('deleteIndex').value;
            const paket = pakets[index];

            if (!paket) {
                closeDeleteModal();
                return;
            }

            try {
                await api.delete(`/admin/paket/${paket.id}`);
                closeDeleteModal();
                await loadPaket();
            } catch (error) {
                console.error(error);
                alert(error.response?.data?.message || 'Gagal menghapus paket');
            }
        }

        // =========================
        //  INIT
        // =========================
        document.addEventListener('DOMContentLoaded', loadPaket);
    </script>
@endpush
