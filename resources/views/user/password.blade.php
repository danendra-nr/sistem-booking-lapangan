@extends('layouts.dashboard')

@section('title', 'Ganti Password')

@section('content')
<div class="max-w-xl bg-white border border-slate-100 p-6 rounded-xl shadow-sm">
    <div class="mb-6 pb-4 border-b border-slate-100">
        <h1 class="text-2xl font-bold text-slate-900">Ganti Password</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui password akun Anda untuk keamanan</p>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('user.password.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">Password Saat Ini</label>
            <input type="password" name="current_password" id="current_password" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
        </div>
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password Baru</label>
            <input type="password" name="password" id="password" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
        </div>
        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white py-2 rounded-lg text-sm font-bold transition cursor-pointer">Ubah Password</button>
    </form>

    <div class="text-center mt-6 pt-4 border-t border-slate-100">
        <a href="{{ route('user.profile') }}" class="text-sm text-orange-600 font-semibold hover:underline">&larr; Kembali ke Edit Profil</a>
    </div>
</div>
@endsection
