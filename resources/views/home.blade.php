@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<div class="bg-white border-b border-slate-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="text-orange-600 font-semibold uppercase tracking-wider text-sm bg-orange-50 px-3 py-1 rounded-full">Booking Lapangan Olahraga</span>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 mt-4 tracking-tight">Cari & Pesan Lapangan Terpercaya</h1>
        <p class="text-slate-500 mt-3 max-w-2xl mx-auto text-base sm:text-lg">Proses pemesanan cepat secara online untuk cabang olahraga Futsal, Badminton, Basket, dan Tenis dengan sistem konfirmasi instan.</p>
    </div>
</div>

<!-- Kategori Filter & Lapangan -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Category Tab Filters -->
    <div class="flex flex-wrap justify-center gap-2 mb-10">
        <a href="{{ route('home') }}" class="px-5 py-2.5 rounded-lg text-sm font-semibold border {{ !$type ? 'bg-orange-600 border-orange-600 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300' }} transition">
            Semua Lapangan
        </a>
        <a href="{{ route('home', ['type' => 'futsal']) }}" class="px-5 py-2.5 rounded-lg text-sm font-semibold border {{ $type === 'futsal' ? 'bg-orange-600 border-orange-600 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300' }} transition">
            Futsal
        </a>
        <a href="{{ route('home', ['type' => 'badminton']) }}" class="px-5 py-2.5 rounded-lg text-sm font-semibold border {{ $type === 'badminton' ? 'bg-orange-600 border-orange-600 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300' }} transition">
            Badminton
        </a>
        <a href="{{ route('home', ['type' => 'basket']) }}" class="px-5 py-2.5 rounded-lg text-sm font-semibold border {{ $type === 'basket' ? 'bg-orange-600 border-orange-600 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300' }} transition">
            Basket
        </a>
        <a href="{{ route('home', ['type' => 'tenis']) }}" class="px-5 py-2.5 rounded-lg text-sm font-semibold border {{ $type === 'tenis' ? 'bg-orange-600 border-orange-600 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300' }} transition">
            Tenis
        </a>
        <a href="{{ route('home', ['type' => 'lainnya']) }}" class="px-5 py-2.5 rounded-lg text-sm font-semibold border {{ $type === 'lainnya' ? 'bg-orange-600 border-orange-600 text-white shadow-sm' : 'bg-white border-slate-200 text-slate-600 hover:border-slate-300' }} transition">
            Lainnya
        </a>
    </div>

    <!-- Grid Lapangan -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($fields as $field)
            <div class="bg-white border border-slate-100 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <!-- Display Image Lapangan Dummy jika null -->
                    <div class="h-48 bg-slate-100 flex items-center justify-center text-slate-400 relative">
                        @if($field->image)
                            <img src="{{ asset('storage/' . $field->image) }}" class="w-full h-full object-cover" alt="{{ $field->name }}">
                        @else
                            <!-- Placeholder icon & background -->
                            <div class="text-center">
                                <span class="text-5xl font-bold uppercase text-slate-300">{{ substr($field->type, 0, 3) }}</span>
                            </div>
                        @endif
                        <span class="absolute top-3 left-3 bg-white text-orange-600 border border-orange-100 font-bold uppercase text-xs px-2.5 py-1 rounded-md">
                            {{ $field->type }}
                        </span>
                    </div>

                    <div class="p-6">
                        <h3 class="font-bold text-lg text-slate-900 mb-2">{{ $field->name }}</h3>
                        <p class="text-slate-500 text-sm mb-4 line-clamp-2">{{ $field->description ?? 'Tidak ada deskripsi.' }}</p>
                    </div>
                </div>

                <div class="px-6 pb-6 pt-4 border-t border-slate-50 flex items-center justify-between">
                    <div>
                        <span class="text-xs text-slate-400 block">Harga / Jam</span>
                        <span class="font-extrabold text-orange-600 text-lg">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
                    </div>
                    <a href="{{ route('booking.form', $field->id) }}" class="bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold px-4 py-2.5 rounded-lg transition cursor-pointer">
                        Pesan Sekarang
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 bg-white border border-slate-100 rounded-xl">
                <p class="text-slate-400">Tidak ada lapangan yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>

    <!-- CTA Section Whatsapp di bawah list lapangan -->
    @if(!empty($contactPhone))
        <div id="contact" class="mt-16 bg-emerald-50 border border-emerald-100 rounded-2xl p-8 sm:p-10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="space-y-2 text-center md:text-left">
                <h3 class="text-xl sm:text-2xl font-bold text-slate-900">Punya pertanyaan seputar booking lapangan?</h3>
                <p class="text-sm sm:text-base text-slate-600">Hubungi CS kami secara instan via WhatsApp untuk bantuan dan informasi operasional lapangan.</p>
            </div>
                @php
                    $cleanPhone = preg_replace('/[^0-9]/', '', $contactPhone);
                    if (str_starts_with($cleanPhone, '0')) {
                        $cleanPhone = '62' . substr($cleanPhone, 1);
                    }
                @endphp
                <a href="https://wa.me/{{ $cleanPhone }}" target="_blank" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-6 py-3.5 rounded-xl shadow-sm transition cursor-pointer text-sm">
                    <i class="fa-brands fa-whatsapp text-lg"></i>
                    Hubungi Via WhatsApp
                </a>
            </div>
        </div>
    @endif
</div>
@endsection
