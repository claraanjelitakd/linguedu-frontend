@extends('layouts.admin')
@section('title', 'Manajemen User')

@section('content')
    {{-- CSS DataTables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.3/css/dataTables.dataTables.min.css">

    {{-- Header --}}
    <div class="le-page-head">
        <div>
            <h1>Manajemen User</h1>
            <p>Verifikasi pendaftaran, kelola akun member dan admin.</p>
        </div>

        {{-- Menu Navigasi Tab --}}
        <div class="le-tabs">
            <button onclick="showPage('list')" data-page="list" class="tab-btn le-tab is-active">
                <i class="bi bi-people"></i> Daftar User
            </button>
            <button onclick="showPage('create')" data-page="create" class="tab-btn le-tab">
                <i class="bi bi-person-plus"></i> Tambah User
            </button>
        </div>
    </div>

    {{-- PAGE: LIST USER --}}
    <div id="page-list" class="page-section">
        <div class="le-card le-card__body">
            <h2 class="le-card__title mb-4">Daftar User</h2>

            <div class="le-table-wrap">
                <table id="usersTable" class="le-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="text-center">Bukti TF</th>
                            <th class="text-center">Detail</th>
                            <th class="text-center">Edit</th>
                            <th class="text-center">Hapus</th>
                            <th class="text-center">Aktif/Nonaktif</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($users as $user)
                                @php
                                    $isActive = !empty($user['email_verified_at'] ?? null);

                                    // relasi dari API bisa muncul sebagai 'latestRegistrasi' atau 'latest_registrasi'
                                    $latest = $user['latest_registrasi'] ?? ($user['latestRegistrasi'] ?? null);
                                    $buktiPath = $latest['bukti_byr'] ?? null; // contoh: "foto_bukti/xxx.png"

                                    // kalau ada bukti → ambil dari backend: http://127.0.0.1:8000/storage/foto_bukti/xxx.png
                                    // kalau tidak ada → null (nanti ditampilkan teks "Tidak ada")
                                    $buktiUrl = $buktiPath
                                        ? 'http://127.0.0.1:8000/storage/' . ltrim($buktiPath, '/')
                                        : null;
                                @endphp

                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <img class="le-avatar" alt="" src="https://ui-avatars.com/api/?name={{ urlencode($user['name']) }}&background=eef2ff&color=4338ca&bold=true">
                                        <span class="font-bold text-slate-800">{{ $user['name'] }}</span>
                                    </div>
                                </td>
                                <td>{{ $user['email'] }}</td>
                                <td><span class="le-badge {{ ($user['role'] ?? '') === 'admin' ? 'le-badge--brand' : '' }}">{{ $user['role'] ?? '-' }}</span></td>

                                <td>
                                    <span class="le-badge {{ $isActive ? 'le-badge--success' : 'le-badge--warning' }}">
                                        <i class="bi {{ $isActive ? 'bi-check-circle-fill' : 'bi-hourglass-split' }}"></i>
                                        {{ $isActive ? 'Aktif' : 'Belum Aktif' }}
                                    </span>
                                </td>

                                {{-- BUKTI TRANSFER --}}
                                <td class="text-center">
                                    @if ($buktiUrl)
                                        <img src="{{ $buktiUrl }}" alt="Bukti Transfer"
                                            class="w-12 h-12 object-cover rounded-lg mx-auto cursor-pointer ring-1 ring-slate-200"
                                            onclick="window.open('{{ $buktiUrl }}', '_blank')">
                                    @else
                                        <span class="text-xs text-slate-400">Tidak ada</span>
                                    @endif
                                </td>

                                {{-- DETAIL --}}
                                <td class="text-center">
                                    <button type="button" title="Detail"
                                        onclick="showUserDetail(
                    {{ json_encode($user['name']) }},
                    {{ json_encode($user['email']) }},
                    {{ json_encode($user['role'] ?? '-') }},
                    {{ json_encode($isActive ? 'Aktif' : 'Belum Aktif') }}
                )"
                                        class="le-btn le-btn--soft le-btn--icon">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </td>

                                {{-- EDIT --}}
                                <td class="text-center">
                                    <button type="button" title="Edit"
                                        onclick="showEditForm(
                    {{ $user['id'] }},
                    {{ json_encode($user['name']) }},
                    {{ json_encode($user['email']) }},
                    {{ json_encode($user['role'] ?? 'member') }},
                    {{ $isActive ? 'true' : 'false' }}
                )"
                                        class="le-btn le-btn--warning-soft le-btn--icon">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                </td>

                                {{-- HAPUS --}}
                                <td class="text-center">
                                    <button type="button" title="Hapus"
                                        onclick="showDelete({{ $user['id'] }}, {{ json_encode($user['name']) }})"
                                        class="le-btn le-btn--danger-soft le-btn--icon">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>

                                {{-- AKTIF / NONAKTIF --}}
                                <td class="text-center">
                                    @if (($user['role'] ?? 'member') === 'member')
                                        <button type="button" title="{{ $isActive ? 'Nonaktifkan' : 'Aktifkan' }}"
                                            onclick="toggleActive({{ $user['id'] }})"
                                            class="le-btn le-btn--sm {{ $isActive ? 'le-btn--ghost' : 'le-btn--success' }}">
                                            <i class="bi {{ $isActive ? 'bi-slash-circle' : 'bi-check2' }}"></i> {{ $isActive ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    @else
                                        <span class="text-slate-300 text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- PAGE: CREATE USER --}}
    <div id="page-create" class="page-section hidden">
        <div class="le-card le-card__body max-w-3xl">
            <h2 class="le-card__title mb-5">Tambah User Baru</h2>

            <form id="createForm">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
                    <div class="le-field">
                        <label class="le-label" for="create-name">Nama Lengkap</label>
                        <input id="create-name" type="text" class="le-input" placeholder="Masukkan nama user" required>
                    </div>
                    <div class="le-field">
                        <label class="le-label" for="create-email">Email</label>
                        <input id="create-email" type="email" class="le-input" placeholder="email@contoh.com" required>
                    </div>
                    <div class="le-field">
                        <label class="le-label" for="create-password">Password</label>
                        <input id="create-password" type="password" class="le-input" placeholder="Minimal 6 karakter" required>
                    </div>
                    <div class="le-field">
                        <label class="le-label" for="create-role">Role</label>
                        <select id="create-role" class="le-select">
                            <option value="admin">Admin</option>
                            <option value="member" selected>Member</option>
                        </select>
                    </div>
                </div>

                <button class="le-btn le-btn--primary mt-2"><i class="bi bi-check2"></i> Simpan User</button>
            </form>
        </div>
    </div>

    {{-- PAGE: DETAIL USER --}}
    <div id="page-detail" class="page-section hidden le-card le-card__body max-w-2xl">
        <h2 class="le-card__title mb-5">Detail User</h2>

        <dl class="grid sm:grid-cols-2 gap-3 m-0">
            <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold text-slate-500">Nama</dt><dd class="font-bold m-0 mt-1" id="detail-name"></dd></div>
            <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold text-slate-500">Email</dt><dd class="font-bold m-0 mt-1 break-all" id="detail-email"></dd></div>
            <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold text-slate-500">Role</dt><dd class="font-bold m-0 mt-1" id="detail-role"></dd></div>
            <div class="rounded-xl bg-slate-50 p-4"><dt class="text-xs font-semibold text-slate-500">Status</dt><dd class="font-bold m-0 mt-1" id="detail-status"></dd></div>
        </dl>

        <button onclick="showPage('list')" class="le-btn le-btn--ghost mt-5"><i class="bi bi-arrow-left"></i> Kembali</button>
    </div>

    {{-- PAGE: EDIT USER --}}
    <div id="page-edit" class="page-section hidden le-card le-card__body max-w-3xl">
        <h2 class="le-card__title mb-5">Edit User</h2>

        <form id="editForm">
            @csrf
            <input type="hidden" id="edit-id">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4">
                <div class="le-field">
                    <label class="le-label" for="edit-name">Nama Lengkap</label>
                    <input id="edit-name" type="text" class="le-input">
                </div>
                <div class="le-field">
                    <label class="le-label" for="edit-email">Email</label>
                    <input id="edit-email" type="email" class="le-input">
                </div>
                <div class="le-field">
                    <label class="le-label" for="edit-role">Role</label>
                    <select id="edit-role" class="le-select">
                        <option value="admin">Admin</option>
                        <option value="member">Member</option>
                    </select>
                </div>
                <div class="le-field">
                    <label class="le-label" for="edit-status">Status</label>
                    <select id="edit-status" class="le-select">
                        <option value="1">Aktif</option>
                        <option value="0">Belum Aktif</option>
                    </select>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 mt-2">
                <button class="le-btn le-btn--primary"><i class="bi bi-check2"></i> Update User</button>
                <button type="button" onclick="showPage('list')" class="le-btn le-btn--ghost">Kembali</button>
            </div>
        </form>
    </div>

    {{-- PAGE: DELETE USER --}}
    <div id="page-delete" class="page-section hidden le-card le-card__body text-center max-w-lg mx-auto">
        <span class="le-stat__icon le-tint-rose mx-auto" style="width:60px;height:60px;font-size:26px"><i class="bi bi-trash3"></i></span>
        <h2 class="text-lg font-extrabold mt-4 mb-2">Hapus User</h2>

        <p class="text-slate-500 mb-6">
            Apakah Anda yakin ingin menghapus user <strong id="delete-name" class="text-slate-900"></strong>?
        </p>

        <input type="hidden" id="delete-id">

        <div class="flex justify-center gap-3">
            <button onclick="showPage('list')" class="le-btn le-btn--ghost">Batal</button>
            <button id="delete-confirm" class="le-btn le-btn--danger"><i class="bi bi-trash3"></i> Hapus</button>
        </div>
    </div>

    {{-- Script Navigasi, DataTables & API --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/2.0.3/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        const api = axios.create({
            baseURL: "http://127.0.0.1:8000/api",
            headers: {
                Accept: "application/json",
                Authorization: 'Bearer ' + @json(session('api_token')),
            },
        });

        function showPage(page) {
            document.querySelectorAll('.page-section').forEach(e => e.classList.add('hidden'));
            document.getElementById('page-' + page).classList.remove('hidden');
            // tampilan tab aktif
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.toggle('is-active', b.dataset.page === page));
        }

        function showUserDetail(name, email, role, status) {
            document.getElementById('detail-name').textContent = name;
            document.getElementById('detail-email').textContent = email;
            document.getElementById('detail-role').textContent = role;
            document.getElementById('detail-status').textContent = status;
            showPage('detail');
        }

        function showEditForm(id, name, email, role, isActive) {
            document.getElementById("edit-id").value = id;
            document.getElementById("edit-name").value = name;
            document.getElementById("edit-email").value = email;

            const roleSelect = document.getElementById("edit-role");
            roleSelect.value = role || 'member';

            const statusSelect = document.getElementById("edit-status");
            statusSelect.value = isActive ? '1' : '0';

            showPage('edit');
        }

        function showDelete(id, name) {
            document.getElementById('delete-id').value = id;
            document.getElementById('delete-name').textContent = name;
            showPage('delete');
        }

        // CREATE USER → POST /api/admin/users
        document.getElementById('createForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const name = document.getElementById('create-name').value;
            const email = document.getElementById('create-email').value;
            const password = document.getElementById('create-password').value;
            const role = document.getElementById('create-role').value;

            try {
                await api.post('/admin/users', {
                    name,
                    email,
                    password,
                    role,
                    is_active: true,
                });

                alert('User berhasil dibuat');
                window.location.reload();
            } catch (error) {
                console.error(error);
                alert(error.response?.data?.message || 'Gagal membuat user');
            }
        });

        // EDIT USER → PUT /api/admin/users/{id}
        document.getElementById('editForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const id = document.getElementById('edit-id').value;
            const name = document.getElementById('edit-name').value;
            const email = document.getElementById('edit-email').value;
            const role = document.getElementById('edit-role').value;
            const is_active = document.getElementById('edit-status').value === '1';

            try {
                await api.put(`/admin/users/${id}`, {
                    name,
                    email,
                    role,
                    is_active,
                });

                alert('User berhasil diupdate');
                window.location.reload();
            } catch (error) {
                console.error(error);
                alert(error.response?.data?.message || 'Gagal update user');
            }
        });

        // DELETE USER → DELETE /api/admin/users/{id}
        document.getElementById('delete-confirm').addEventListener('click', async () => {
            const id = document.getElementById('delete-id').value;

            try {
                await api.delete(`/admin/users/${id}`);
                alert('User berhasil dihapus');
                window.location.reload();
            } catch (error) {
                console.error(error);
                alert(error.response?.data?.message || 'Gagal menghapus user');
            }
        });

        // TOGGLE AKTIF / NONAKTIF
        async function toggleActive(id) {
            if (!confirm('Ubah status aktif user ini?')) return;

            try {
                await api.patch(`/admin/users/${id}/toggle-verify`);
                window.location.reload();
            } catch (error) {
                console.error(error);
                alert(error.response?.data?.message || 'Gagal mengubah status user');
            }
        }

        // DataTables init
        $(document).ready(function() {
            $('#usersTable').DataTable({
                pageLength: 10,
                ordering: true,
                columnDefs: [{
                        orderable: false,
                        targets: 4
                    }, // kolom Aksi
                ],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_–_END_ dari _TOTAL_ user",
                    infoEmpty: "Tidak ada data",
                    zeroRecords: "Tidak ditemukan user yang cocok",
                    paginate: {
                        first: "Pertama",
                        last: "Terakhir",
                        next: "›",
                        previous: "‹"
                    }
                }
            });
        });

        // Jam kecil kanan atas
        function updateClock() {
            const el = document.getElementById('clock');
            if (!el) return;
            const now = new Date();
            el.textContent = now.toLocaleString('id-ID', {
                weekday: 'short',
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
            });
        }
        setInterval(updateClock, 1000);
        updateClock();

        showPage('list');
    </script>
@endsection
