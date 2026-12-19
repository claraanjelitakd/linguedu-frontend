@extends('member.dashboard.main')

@section('title', 'Profil Saya')
@section('page_title', 'Profil Saya')

@section('content')
    <div class="max-w-4xl mx-auto">

        <div class="le-card overflow-hidden">
            <div class="h-28 md:h-36" style="background: radial-gradient(120% 140% at 100% 0%, #8b5cf6 0%, transparent 55%), linear-gradient(135deg, #4338ca, #6366f1);"></div>
            <div class="px-5 md:px-8 pb-6 -mt-12 flex flex-col sm:flex-row sm:items-end gap-4">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=ffffff&color=4f46e5&bold=true&size=160"
                    class="w-24 h-24 rounded-3xl border-4 border-white shadow-lg bg-white" alt="">
                <div class="flex-1">
                    <h1 class="text-2xl font-extrabold m-0">{{ Auth::user()->name }}</h1>
                    <p class="text-sm text-slate-500 m-0">{{ Auth::user()->email }}</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="le-btn le-btn--primary self-start sm:self-auto">
                    <i class="bi bi-pencil-square"></i> Edit Profil
                </a>
            </div>
        </div>

        <div class="le-card mt-6">
            <div class="le-card__head">
                <div>
                    <h2 class="le-card__title">Informasi Akun</h2>
                    <p class="le-card__sub">Kelola informasi akun Anda</p>
                </div>
            </div>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-4 p-5 md:p-6 m-0">
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold text-slate-500">Nama Lengkap</dt>
                    <dd class="font-bold text-slate-900 m-0 mt-1">{{ Auth::user()->name }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold text-slate-500">Email</dt>
                    <dd class="font-bold text-slate-900 m-0 mt-1 break-all">{{ Auth::user()->email }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold text-slate-500">Role</dt>
                    <dd class="font-bold text-slate-900 m-0 mt-1 capitalize">{{ Auth::user()->role ?? 'member' }}</dd>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <dt class="text-xs font-semibold text-slate-500">Status Akun</dt>
                    <dd class="m-0 mt-1"><span class="le-badge le-badge--success"><i class="bi bi-check-circle-fill"></i> Aktif</span></dd>
                </div>
            </dl>
            <div class="px-5 md:px-6 py-4 border-t border-slate-100 flex justify-between items-center">
                <a href="{{ route('dashboard.index') }}" class="le-btn le-btn--ghost le-btn--sm">
                    <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
                </a>
                <a href="{{ route('logout.simulasi') }}" class="le-btn le-btn--danger-soft le-btn--sm">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>
@endsection
