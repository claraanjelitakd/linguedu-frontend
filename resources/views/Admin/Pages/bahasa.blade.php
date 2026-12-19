@extends('layouts.admin')
@section('title', 'Manajemen Bahasa')

@section('content')
    <div class="le-admin-page">

        {{-- HEADER --}}
        <div class="le-page-head">
            <h1>Manajemen Bahasa</h1>

            <button onclick="openAddModal()"
                class="le-btn le-btn--primary">
                <i class="bi bi-plus-lg"></i> Tambah Bahasa
            </button>
        </div>



        {{-- TABEL --}}
        <div class="le-card le-table-wrap">
            <table class="le-table">
                <thead>
                    <tr>
                        <th class="text-left w-1/4">Nama Bahasa</th>
                        <th class="text-left w-2/4">Deskripsi</th>
                        <th class="text-center w-1/4">Aksi</th>
                    </tr>
                </thead>
                <tbody id="bahasaList"></tbody>
            </table>
        </div>
    </div>

    {{-- ================= MODAL TAMBAH ================= --}}
    <div id="addModal" class="le-modal-backdrop hidden">
        <div class="le-modal">
            <h2 class="text-xl font-extrabold mb-5">Tambah Bahasa</h2>

            <div class="mb-4">
                <label class="le-label">Nama Bahasa</label>
                <input id="addNama" type="text" class="le-input mt-1"
                    placeholder="Contoh: Inggris">
            </div>

            <div class="mb-4">
                <label class="le-label">Deskripsi</label>
                <textarea id="addDesc" class="le-input mt-1" rows="3"
                    placeholder="Contoh: Bahasa Inggris untuk kebutuhan umum, bisnis, dst."></textarea>
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <button onclick="closeAddModal()" class="le-btn le-btn--ghost">
                    Batal
                </button>
                <button onclick="saveAdd()" class="le-btn le-btn--primary">
                    Simpan
                </button>
            </div>
        </div>
    </div>

    {{-- ================= MODAL EDIT ================= --}}
    <div id="editModal" class="le-modal-backdrop hidden">
        <div class="le-modal">
            <h2 class="text-xl font-extrabold mb-5">Edit Bahasa</h2>

            <input type="hidden" id="editIndex">

            <div class="mb-4">
                <label class="le-label">Nama Bahasa</label>
                <input id="editNama" type="text" class="le-input mt-1">
            </div>

            <div class="mb-4">
                <label class="le-label">Deskripsi</label>
                <textarea id="editDesc" class="le-input mt-1" rows="3"></textarea>
            </div>

            <div class="flex justify-end gap-2 mt-6">
                <button onclick="closeEditModal()" class="le-btn le-btn--ghost">
                    Batal
                </button>
                <button onclick="saveEdit()" class="le-btn le-btn--primary">
                    Update
                </button>
            </div>
        </div>
    </div>

    {{-- ================= MODAL DELETE ================= --}}
    <div id="deleteModal" class="le-modal-backdrop hidden">
        <div class="le-modal text-center" style="max-width:420px">
            <h2 class="text-lg font-extrabold mt-1 mb-2">Hapus Bahasa Ini?</h2>
            <p class="text-sm text-slate-600 mb-4">
                Jika bahasa masih dipakai di kursus, penghapusan bisa gagal.
            </p>

            <input type="hidden" id="deleteIndex">

            <div class="flex justify-center mt-2">
                <button onclick="closeDeleteModal()" class="le-btn le-btn--ghost">
                    Batal
                </button>
                <button onclick="confirmDelete()" class="le-btn le-btn--danger">
                    Hapus
                </button>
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

        let bahasas = [];

        // ================= LOAD DATA =================
        async function loadBahasa() {
            try {
                const res = await api.get('/admin/bahasa');
                // backend kita kirim { data: [...] }
                bahasas = Array.isArray(res.data.data) ? res.data.data : res.data;
                renderBahasa();
            } catch (e) {
                console.error(e);
                alert('Gagal memuat bahasa');
            }
        }

        function truncate(text, length = 80) {
            if (!text) return '-';
            return text.length > length ? text.substring(0, length) + '…' : text;
        }

        function renderBahasa() {
            const list = document.getElementById('bahasaList');
            list.innerHTML = '';

            if (!bahasas.length) {
                list.innerHTML = `
                    <tr>
                        <td colspan="3" class="p-6 text-center text-slate-400 text-sm">
                            Belum ada data bahasa.
                        </td>
                    </tr>`;
                return;
            }

            bahasas.forEach((b, i) => {
                list.innerHTML += `
                    <tr >
                        <td class="p-4 font-semibold text-slate-800 align-top">
                            ${b.nama_bahasa}
                        </td>
                        <td class="p-4 text-sm text-slate-600 align-top">
                            ${truncate(b.desc ?? '')}
                        </td>
                        <td class="p-4 text-center space-x-2 align-top">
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

        // ================= ADD =================
        function openAddModal() {
            document.getElementById('addNama').value = '';
            document.getElementById('addDesc').value = '';
            const m = document.getElementById('addModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeAddModal() {
            document.getElementById('addModal').classList.add('hidden');
        }

        async function saveAdd() {
            const nama = document.getElementById('addNama').value.trim();
            const desc = document.getElementById('addDesc').value.trim();

            if (!nama) {
                alert('Nama bahasa wajib diisi');
                return;
            }

            try {
                await api.post('/admin/bahasa', {
                    nama_bahasa: nama,
                    desc: desc || null,
                });
                closeAddModal();
                await loadBahasa();
            } catch (e) {
                console.error(e);
                alert(e.response?.data?.message || 'Gagal menambah bahasa');
            }
        }

        // ================= EDIT =================
        function openEditModal(index) {
            const b = bahasas[index];
            if (!b) return;

            document.getElementById('editIndex').value = index;
            document.getElementById('editNama').value = b.nama_bahasa || '';
            document.getElementById('editDesc').value = b.desc || '';

            const m = document.getElementById('editModal');
            m.classList.remove('hidden');
            m.classList.add('flex');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.add('hidden');
        }

        async function saveEdit() {
            const index = document.getElementById('editIndex').value;
            const b = bahasas[index];
            if (!b) return;

            const nama = document.getElementById('editNama').value.trim();
            const desc = document.getElementById('editDesc').value.trim();

            if (!nama) {
                alert('Nama bahasa wajib diisi');
                return;
            }

            try {
                await api.put(`/admin/bahasa/${b.id}`, {
                    nama_bahasa: nama,
                    desc: desc || null,
                });
                closeEditModal();
                await loadBahasa();
            } catch (e) {
                console.error(e);
                alert(e.response?.data?.message || 'Gagal mengupdate bahasa');
            }
        }

        // ================= DELETE =================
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
            const b = bahasas[index];
            if (!b) {
                closeDeleteModal();
                return;
            }

            try {
                await api.delete(`/admin/bahasa/${b.id}`);
                closeDeleteModal();
                await loadBahasa();
            } catch (e) {
                console.error(e);
                alert(e.response?.data?.message || 'Gagal menghapus bahasa (mungkin masih dipakai di kursus)');
            }
        }

        document.addEventListener('DOMContentLoaded', loadBahasa);
    </script>
@endpush
