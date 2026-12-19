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
        @if (session('success'))
            <div class="le-alert mb-4" style="background:var(--le-success-bg);color:#15803d">
                <i class="bi bi-check-circle-fill"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if ($errors->any())
            <div class="le-alert le-alert--danger mb-4">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        <form id="profileForm" action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="le-field">
                <label class="le-label" for="name">Nama</label>
                <div class="le-input-group">
                    <i class="bi bi-person"></i>
                    <input id="name" name="name" type="text" required value="{{ old('name', Auth::user()->name) }}" class="le-input">
                </div>
            </div>

            <div class="le-field">
                <label class="le-label" for="email">Email</label>
                <div class="le-input-group">
                    <i class="bi bi-envelope"></i>
                    <input id="email" name="email" type="email" required value="{{ old('email', Auth::user()->email) }}" class="le-input">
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
