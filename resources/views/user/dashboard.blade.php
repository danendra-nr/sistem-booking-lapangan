@extends('layouts.dashboard')

@section('title', 'Dashboard Saya')

@section('content')
<div class="space-y-6">
    <div class="md:flex md:items-center md:justify-between mb-8 pb-4 border-b border-slate-100">
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl font-bold text-slate-900 sm:truncate">Dashboard Pelanggan</h1>
            <p class="text-sm text-slate-500 mt-1">Halo, <strong>{{ auth()->user()->name }}</strong>. Kelola booking lapangan Anda di sini.</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-2">
            <a href="{{ route('home') }}" class="bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold px-4 py-2 rounded-lg transition cursor-pointer">
                Pesan Lapangan Lagi
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50">
            <h3 class="font-bold text-slate-900">Riwayat Pemesanan Anda</h3>
        </div>
        
        <div class="divide-y divide-slate-100">
            @forelse($bookings as $booking)
                <div class="p-6 flex flex-col md:flex-row justify-between gap-6">
                    <div class="flex-grow space-y-2">
                        <div class="flex items-center gap-3">
                            <span class="font-bold text-lg text-slate-900">{{ $booking->field->name }}</span>
                            <span class="text-xs uppercase font-bold text-slate-400">({{ $booking->field->type }})</span>
                        </div>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 text-sm text-slate-600 pt-2">
                            <div>
                                <span class="text-slate-400 block text-xs font-semibold uppercase">Tanggal Sewa</span>
                                <span class="font-medium">{{ $booking->booking_date->format('d M Y') }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-xs font-semibold uppercase">Durasi Waktu</span>
                                <span class="font-medium">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-xs font-semibold uppercase">Total Harga</span>
                                <span class="font-bold text-orange-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Info Pembayaran Rekening -->
                        @if($booking->paymentSetting)
                            @php
                                $isQris = str_starts_with($booking->paymentSetting->account_number, 'payments/');
                            @endphp
                            <div class="mt-4 p-3 bg-slate-50 rounded-lg text-xs border border-slate-100 flex items-center justify-between max-w-lg">
                                <div>
                                    <span class="text-slate-400 block font-semibold">Tujuan Transfer:</span>
                                    @if($isQris)
                                        <span class="font-bold text-slate-800">{{ $booking->paymentSetting->provider_name }} (Scan QRIS)</span>
                                    @else
                                        <span class="font-bold text-slate-800">{{ $booking->paymentSetting->provider_name }} - {{ $booking->paymentSetting->account_number }}</span>
                                    @endif
                                    @if($booking->paymentSetting->account_name)
                                        <span class="text-slate-500 block">a/n {{ $booking->paymentSetting->account_name }}</span>
                                    @endif
                                </div>
                                @if($isQris)
                                    <button onclick="document.getElementById('qris-modal-{{ $booking->id }}').showModal()" class="text-orange-600 font-bold hover:underline cursor-pointer">Lihat QRIS &rarr;</button>
                                    
                                    <dialog id="qris-modal-{{ $booking->id }}" class="backdrop:bg-slate-900/50 rounded-xl border border-slate-100 p-6 w-full max-w-xs bg-white shadow-2xl focus:outline-none fixed inset-0 m-auto text-center">
                                        <div class="flex justify-between items-center mb-3 pb-2 border-b border-slate-100">
                                            <h4 class="font-bold text-slate-900 text-sm">Scan QRIS {{ $booking->paymentSetting->provider_name }}</h4>
                                            <button onclick="document.getElementById('qris-modal-{{ $booking->id }}').close()" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
                                        </div>
                                        <img src="{{ asset('storage/' . $booking->paymentSetting->account_number) }}" alt="QRIS" class="w-full h-auto object-contain rounded-lg border border-slate-100">
                                        <p class="text-[10px] text-slate-400 mt-2">Silakan scan kode QR di atas untuk menyelesaikan pembayaran.</p>
                                    </dialog>
                                @elseif(str_contains($booking->paymentSetting->account_number, 'http'))
                                    <a href="{{ $booking->paymentSetting->account_number }}" target="_blank" class="text-orange-600 font-bold hover:underline">Lihat QRIS &rarr;</a>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="flex flex-col items-start md:items-end justify-between gap-4">
                        <!-- Status Badge -->
                        <div>
                            @if($booking->status === 'pending')
                                <span class="bg-amber-50 text-amber-700 border border-amber-200 text-xs px-3 py-1.5 rounded-full font-bold uppercase tracking-wider">Menunggu Verifikasi</span>
                            @elseif($booking->status === 'approved')
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs px-3 py-1.5 rounded-full font-bold uppercase tracking-wider">Disetujui</span>
                            @else
                                <span class="bg-rose-50 text-rose-700 border border-rose-200 text-xs px-3 py-1.5 rounded-full font-bold uppercase tracking-wider">Ditolak</span>
                            @endif
                        </div>

                        <!-- Form Upload Bukti Transfer -->
                        @if($booking->status === 'pending')
                            <div class="w-full md:w-auto">
                                @if($booking->payment_proof)
                                    <div class="text-xs text-slate-500 mb-2 flex items-center gap-1">
                                        <span>Bukti terunggah:</span>
                                        <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="text-orange-600 font-bold hover:underline">Lihat Bukti</a>
                                    </div>
                                @endif

                                <form action="{{ route('booking.upload_payment', $booking->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-2">
                                    @csrf
                                    <input type="file" name="payment_proof" required class="text-xs text-slate-500 border border-slate-200 rounded-lg px-2 py-1.5 bg-white focus:outline-none w-full sm:w-auto">
                                    <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold px-3 py-2 rounded-lg transition cursor-pointer">
                                        Upload Bukti
                                    </button>
                                </form>
                            </div>
                        @else
                            @if($booking->payment_proof)
                                <div class="text-xs text-slate-500">
                                    <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="text-orange-600 font-bold hover:underline">Lihat Bukti Transfer</a>
                                </div>
                            @endif
                        @endif

                        <!-- Tampilkan Catatan Admin -->
                        @if($booking->admin_note)
                            <div class="mt-2 text-xs bg-slate-50 border border-slate-100 p-2.5 rounded-lg max-w-[250px] text-left">
                                <span class="font-bold text-slate-700 block mb-0.5">Catatan Admin:</span>
                                <span class="text-slate-600 block italic">"{{ $booking->admin_note }}"</span>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center">
                    <p class="text-slate-400">Anda belum memiliki riwayat pemesanan lapangan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
