@extends('member.dashboard.main')

@section('title', 'Edit Profil')
@section('page_title', 'Edit Profil')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="le-page-head">
        <div>
            <h1>Edit Profil</h1>
            <p>Perbarui nama dan email akunmu.</p>
        </div>
    </div>

    <div class="le-card le-card__body">
        <div id="alert" class="hidden mb-4 text-center text-sm"></div>

        <form id="profileForm">
            @csrf
            <input type="hidden" id="user_id" value="{{ session('user')['id'] }}">

            <div class="le-field">
                <label class="le-label" for="name">Nama</label>
                <div class="le-input-group">
                    <i class="bi bi-person"></i>
                    <input id="name" type="text" value="{{ session('user')['name'] }}" class="le-input">
                </div>
            </div>

            <div class="le-field">
                <label class="le-label" for="email">Email</label>
                <div class="le-input-group">
                    <i class="bi bi-envelope"></i>
                    <input id="email" type="email" value="{{ session('user')['email'] }}" class="le-input">
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row gap-3 sm:justify-end mt-6">
                <a href="{{ route('dashboard.profile') }}" class="le-btn le-btn--ghost">Batal</a>
                <button class="le-btn le-btn--primary">
                    <i class="bi bi-check2"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
const api = axios.create({
    baseURL: "http://127.0.0.1:8000/api",
    headers: {
        Accept: "application/json"
    }
});

document.getElementById("profileForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const name  = document.getElementById("name").value;
    const email = document.getElementById("email").value;

    try {
        const res = await api.post("/profile", { name, email });

        alert("✅ Profil berhasil diperbarui");
        location.reload();

    } catch (err) {
        alert("❌ Gagal menyimpan profil");
        console.error(err.response.data);
    }
});
</script>
@endpush
