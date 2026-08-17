@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="max-w-md mx-auto mt-12 p-6 bg-white border border-slate-100 rounded-xl shadow-sm">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Selamat Datang Kembali</h2>
        <p class="text-sm text-slate-500 mt-1">Silakan masuk ke akun Anda</p>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
        </div>
        <div>
            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
            <input type="password" name="password" id="password" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
        </div>
        <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white py-2 rounded-lg text-sm font-bold transition cursor-pointer">Masuk Sekarang</button>
    </form>

    <div class="text-center mt-6 pt-4 border-t border-slate-100">
        <p class="text-sm text-slate-500">Belum punya akun? <a href="{{ route('register') }}" class="text-orange-600 font-semibold hover:underline">Daftar disini</a></p>
    </div>
</div>
@endsection
