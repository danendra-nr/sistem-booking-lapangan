@extends('layouts.dashboard')

@section('title', 'Edit Profil')

@section('content')
<div class="max-w-xl bg-white border border-slate-100 p-6 rounded-xl shadow-sm">
    <div class="mb-6 pb-4 border-b border-slate-100">
        <h1 class="text-2xl font-bold text-slate-900">Edit Profil</h1>
        <p class="text-sm text-slate-500 mt-1">Perbarui informasi akun Anda</p>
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

    <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name) }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
        </div>
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
        </div>
        <div>
            <label for="whatsapp" class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp Aktif</label>
            <input type="text" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', auth()->user()->whatsapp) }}" required placeholder="Contoh: 081234567890" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
        </div>
        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white py-2 rounded-lg text-sm font-bold transition cursor-pointer">Simpan Perubahan</button>
    </form>

    <div class="text-center mt-6 pt-4 border-t border-slate-100">
        <a href="{{ route('user.password') }}" class="text-sm text-orange-600 font-semibold hover:underline">Ganti Password &rarr;</a>
    </div>
</div>
@endsection
