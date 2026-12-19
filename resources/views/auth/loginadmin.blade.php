@extends('layouts.auth')
@section('title', 'Login Admin - LinguEdu')
@section('panel_title', 'Panel admin LinguEdu')
@section('panel_text', 'Kelola member, paket, bahasa, materi, kuis, dan ujian sertifikasi dari satu tempat.')

@section('content')
    <div>
        <span class="le-badge le-badge--brand"><i class="bi bi-shield-lock-fill"></i> Administrator</span>
        <h1 class="text-3xl font-extrabold text-slate-900 mt-3 mb-1">Admin Panel</h1>
        <p class="text-slate-500 m-0">Silakan login sebagai administrator.</p>

        {{-- Pesan error login --}}
        @if ($errors->any())
            <div class="le-alert le-alert--danger mt-6">
                <i class="bi bi-exclamation-circle-fill"></i>
                <div>{{ $errors->first() }}</div>
            </div>
        @endif

        {{-- Form Login: login.perform mengarahkan admin ke admin.dashboard --}}
        <form action="{{ route('login.perform') }}" method="POST" class="mt-8">
            @csrf

            {{-- Email --}}
            <div class="le-field">
                <label class="le-label" for="email">Email</label>
                <div class="le-input-group">
                    <i class="bi bi-envelope"></i>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="le-input" placeholder="admin@example.com">
                </div>
            </div>

            {{-- Password --}}
            <div class="le-field">
                <label class="le-label" for="password">Password</label>
                <div class="le-input-group">
                    <i class="bi bi-lock"></i>
                    <input id="password" type="password" name="password" required class="le-input" placeholder="••••••••">
                </div>
            </div>

            {{-- Tombol login --}}
            <button type="submit" class="le-btn le-btn--primary le-btn--lg le-btn--block mt-2">
                Login Admin
            </button>
        </form>

        {{-- Link Back --}}
        <div class="text-center mt-8">
            <a href="{{ route('login') }}" class="text-sm font-bold text-brand-600 hover:text-brand-700">
                Login sebagai User <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
@endsection
