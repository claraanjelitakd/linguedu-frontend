@extends('layouts.main')

@section('title', 'Edit Profil')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-xl shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Edit Profil</h2>

    @if (session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded text-sm">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded text-sm">{{ $errors->first() }}</div>
    @endif

    <form id="profileForm" action="{{ route('profile.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1 text-sm font-semibold">Nama</label>
            <input id="name" name="name" type="text" required
                value="{{ old('name', Auth::user()->name) }}"
                class="w-full border rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block mb-1 text-sm font-semibold">Email</label>
            <input id="email" name="email" type="email" required
                value="{{ old('email', Auth::user()->email) }}"
                class="w-full border rounded px-3 py-2">
        </div>

        <button class="bg-indigo-600 text-white px-5 py-2 rounded">
            Simpan Perubahan
        </button>
    </form>
</div>
@endsection
