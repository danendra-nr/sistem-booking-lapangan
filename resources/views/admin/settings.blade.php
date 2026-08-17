@extends('layouts.dashboard')

@section('title', 'Pengaturan Web')

@section('content')
<div class="space-y-6">
    
    <!-- Header Admin -->
    <div class="md:flex md:items-center md:justify-between mb-8 pb-4 border-b border-slate-100">
        <div class="flex-grow">
            <h1 class="text-2xl font-bold text-slate-900">Pengaturan Web</h1>
            <p class="text-sm text-slate-500 mt-1">Konfigurasi informasi umum nama arena/aplikasi secara global.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-xl bg-white border border-slate-100 p-6 rounded-xl shadow-sm">
        <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Informasi Umum</h3>
        
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label for="app_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Arena / Aplikasi</label>
                <input type="text" name="app_name" id="app_name" value="{{ $appNameVal }}" required placeholder="Contoh: Arena Sport Center" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                <span class="text-xs text-slate-400 mt-1 block">Nama ini akan digunakan pada judul web, navbar, dan footer sistem secara dinamis.</span>
            </div>
            <div>
                <label for="contact_phone" class="block text-sm font-semibold text-slate-700 mb-1">Nomor Kontak WhatsApp Arena (Opsional)</label>
                <input type="text" name="contact_phone" id="contact_phone" value="{{ $contactPhoneVal }}" placeholder="Contoh: 081234567890" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                <span class="text-xs text-slate-400 mt-1 block">Kontak ini akan ditayangkan di halaman utama agar bisa dihubungi oleh pengunjung.</span>
            </div>
            <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-2.5 rounded-lg text-sm transition cursor-pointer">
                Simpan Pengaturan
            </button>
        </form>
    </div>
</div>
@endsection
