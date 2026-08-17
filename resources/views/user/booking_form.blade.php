@extends('layouts.app')

@section('title', 'Pesan ' . $field->name)

@section('content')
<div class="max-w-4xl mx-auto mt-8 px-4 sm:px-6 lg:px-8">
    <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-semibold text-slate-500 hover:text-orange-600 mb-6 transition">
        &larr; Kembali ke Daftar Lapangan
    </a>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Info Lapangan -->
        <div class="md:col-span-1 bg-white border border-slate-100 p-6 rounded-xl shadow-sm">
            <span class="bg-orange-50 text-orange-600 text-xs font-bold uppercase px-2.5 py-1 rounded-md border border-orange-100 inline-block mb-3">
                {{ $field->type }}
            </span>
            <h2 class="text-xl font-bold text-slate-900 mb-2">{{ $field->name }}</h2>
            <p class="text-slate-500 text-sm mb-4">{{ $field->description ?? 'Tidak ada deskripsi.' }}</p>
            <div class="pt-4 border-t border-slate-100">
                <span class="text-xs text-slate-400 block mb-0.5">Harga sewa per jam:</span>
                <span class="text-2xl font-extrabold text-orange-600">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Form Booking -->
        <div class="md:col-span-2 bg-white border border-slate-100 p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Form Pemesanan</h3>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <!-- Tanggal Filter Ketersediaan -->
            <form action="{{ route('booking.form', $field->id) }}" method="GET" class="mb-6 bg-slate-50 p-4 rounded-lg flex flex-wrap gap-4 items-end">
                <div class="flex-grow min-w-[200px]">
                    <label for="date_filter" class="block text-xs font-bold text-slate-500 uppercase mb-1">Pilih Tanggal Untuk Cek Ketersediaan</label>
                    <input type="date" name="date" id="date_filter" value="{{ $date }}" min="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm bg-white focus:outline-none">
                </div>
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white text-sm font-semibold px-4 py-2 rounded-lg transition cursor-pointer">
                    Cek Jadwal
                </button>
            </form>

            <!-- Menampilkan Jadwal yang Terisi -->
            <div class="mb-6">
                <h4 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Slot Terisi Tanggal {{ date('d F Y', strtotime($date)) }} :</h4>
                <div class="flex flex-wrap gap-2">
                    @forelse($bookedSlots as $slot)
                        <span class="bg-red-50 text-red-600 border border-red-100 text-xs px-3 py-1.5 rounded-lg font-semibold">
                            {{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}
                        </span>
                    @empty
                        <span class="text-sm text-slate-500 italic">Belum ada booking pada tanggal ini. Lapangan bebas dipesan!</span>
                    @endforelse
                </div>
            </div>

            <!-- Form Submit Pemesanan -->
            <form action="{{ route('booking.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="field_id" value="{{ $field->id }}">
                <input type="hidden" name="booking_date" value="{{ $date }}">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="start_time" class="block text-sm font-semibold text-slate-700 mb-1">Jam Mulai</label>
                        <select name="start_time" id="start_time" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                            @for($i = 6; $i <= 22; $i++)
                                @php $time = sprintf('%02d:00', $i); @endphp
                                <option value="{{ $time }}" {{ old('start_time') === $time ? 'selected' : '' }}>{{ $time }}</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="end_time" class="block text-sm font-semibold text-slate-700 mb-1">Jam Selesai</label>
                        <select name="end_time" id="end_time" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                            @for($i = 7; $i <= 23; $i++)
                                @php $time = sprintf('%02d:00', $i); @endphp
                                <option value="{{ $time }}" {{ old('end_time') === $time ? 'selected' : '' }}>{{ $time }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div>
                    <label for="payment_setting_id" class="block text-sm font-semibold text-slate-700 mb-1">Metode Pembayaran Tujuan</label>
                    <select name="payment_setting_id" id="payment_setting_id" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                        @foreach($paymentSettings as $pay)
                            @php
                                $isQris = str_starts_with($pay->account_number, 'payments/');
                            @endphp
                            <option value="{{ $pay->id }}">
                                {{ $pay->provider_name }} - 
                                @if($isQris)
                                    Scan QRIS
                                @else
                                    {{ $pay->account_number }}
                                @endif
                                @if($pay->account_name)
                                    (a/n {{ $pay->account_name }})
                                @endif
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="bg-orange-50 border border-orange-100 p-4 rounded-xl text-sm text-orange-800">
                    <p class="font-semibold mb-1">Catatan Penting:</p>
                    <p>Total biaya dihitung dari durasi jam x harga per jam. Lakukan transfer manual setelah berhasil membuat booking, lalu unggah bukti pembayaran di Dashboard.</p>
                </div>

                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 rounded-lg text-sm transition cursor-pointer">
                    Ajukan Pemesanan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
