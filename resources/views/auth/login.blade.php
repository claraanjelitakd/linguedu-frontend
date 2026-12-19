@extends('layouts.auth')
@section('title', 'Login - LinguEdu')

@section('content')
    <div>
        <p class="le-eyebrow m-0">Selamat datang kembali</p>
        <h1 class="text-3xl font-extrabold text-slate-900 mt-2 mb-1">Masuk ke LinguEdu</h1>
        <p class="text-slate-500 m-0">Silakan masuk untuk melanjutkan belajar.</p>

        {{-- Tampilkan Error jika Login Gagal --}}
        @if ($errors->any())
            <div class="le-alert le-alert--danger mt-6">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div><strong>Oops!</strong> {{ $errors->first() }}</div>
            </div>
        @endif

        {{-- Form Login Murni Laravel --}}
        <form action="{{ route('login.perform') }}" method="POST" class="mt-8">
            @csrf

            <div class="le-field">
                <label class="le-label" for="email">Email</label>
                <div class="le-input-group">
                    <i class="bi bi-envelope"></i>
                    <input id="email" type="email" name="email" placeholder="nama@email.com" required
                        value="{{ old('email') }}" class="le-input" autocomplete="email">
                </div>
            </div>

            <div class="le-field">
                <label class="le-label" for="password">Password</label>
                <div class="le-input-group">
                    <i class="bi bi-lock"></i>
                    <input id="password" type="password" name="password" placeholder="••••••••" required
                        class="le-input" autocomplete="current-password">
                </div>
            </div>

            <button type="submit" class="le-btn le-btn--primary le-btn--lg le-btn--block mt-2">
                Masuk Sekarang <i class="bi bi-arrow-right"></i>
            </button>
        </form>

        <div class="mt-8 text-center text-sm text-slate-500">
            Belum punya akun?
            <a href="{{ route('register.simulasi') }}" class="font-bold text-brand-600 hover:text-brand-700">Daftar di sini</a>
        </div>
    </div>
@endsection
