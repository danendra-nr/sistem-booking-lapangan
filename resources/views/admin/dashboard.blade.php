@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
<div class="space-y-6">
    <div class="pb-4 border-b border-slate-100">
        <h1 class="text-2xl font-bold text-slate-900">Verifikasi Booking</h1>
        <p class="text-sm text-slate-500 mt-1">Verifikasi bukti transfer pembayaran user dan kelola operasional.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filter Status Approval -->
    <div class="flex gap-2 mb-6">
        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg text-xs font-bold border {{ !$status ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200' }} transition">
            Semua
        </a>
        <a href="{{ route('admin.dashboard', ['status' => 'pending']) }}" class="px-4 py-2 rounded-lg text-xs font-bold border {{ $status === 'pending' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200' }} transition">
            Pending / Menunggu
        </a>
        <a href="{{ route('admin.dashboard', ['status' => 'approved']) }}" class="px-4 py-2 rounded-lg text-xs font-bold border {{ $status === 'approved' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200' }} transition">
            Disetujui
        </a>
        <a href="{{ route('admin.dashboard', ['status' => 'rejected']) }}" class="px-4 py-2 rounded-lg text-xs font-bold border {{ $status === 'rejected' ? 'bg-slate-800 text-white border-slate-800' : 'bg-white text-slate-600 border-slate-200' }} transition">
            Ditolak
        </a>
    </div>

    <!-- Tabel Approval Booking -->
    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Penyewa</th>
                        <th class="px-6 py-4">No. WhatsApp</th>
                        <th class="px-6 py-4">Lapangan</th>
                        <th class="px-6 py-4">Tanggal & Waktu</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Bukti Bayar</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($bookings as $booking)
                        <tr class="align-middle">
                            <td class="px-6 py-4">
                                <span class="font-bold text-slate-900 block">{{ $booking->user->name }}</span>
                                <span class="text-xs text-slate-400 block">{{ $booking->user->email }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($booking->user->whatsapp)
                                    @php
                                        $userPhone = preg_replace('/[^0-9]/', '', $booking->user->whatsapp);
                                        if (str_starts_with($userPhone, '0')) {
                                            $userPhone = '62' . substr($userPhone, 1);
                                        }
                                    @endphp
                                    <a href="https://wa.me/{{ $userPhone }}" target="_blank" class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-bold px-2.5 py-1.5 rounded-lg hover:bg-emerald-100 transition">
                                        <i class="fa-brands fa-whatsapp text-sm text-emerald-600"></i>
                                        {{ $booking->user->whatsapp }}
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">Tidak ada WA</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-semibold text-slate-800 block">{{ $booking->field->name }}</span>
                                <span class="text-xs uppercase text-slate-400 font-bold">({{ $booking->field->type }})</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="block font-medium">{{ $booking->booking_date->format('d M Y') }}</span>
                                <span class="text-xs text-slate-500">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-orange-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                @if($booking->payment_proof)
                                    <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="inline-block bg-orange-50 border border-orange-100 text-orange-600 text-xs font-bold px-2.5 py-1.5 rounded-lg hover:bg-orange-100 transition">
                                        Lihat Bukti &rarr;
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400 italic">Belum diupload</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if($booking->status === 'pending')
                                    <span class="bg-amber-50 text-amber-700 border border-amber-200 text-xs px-2 py-1 rounded-full font-bold uppercase tracking-wider">Pending</span>
                                @elseif($booking->status === 'approved')
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs px-2 py-1 rounded-full font-bold uppercase tracking-wider">Disetujui</span>
                                @else
                                    <span class="bg-rose-50 text-rose-700 border border-rose-200 text-xs px-2 py-1 rounded-full font-bold uppercase tracking-wider">Ditolak</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                @if($booking->status === 'pending')
                                    <div class="flex justify-end gap-1.5">
                                        <!-- Tombol Pemicu Dialog Action Verifikasi -->
                                        <button onclick="document.getElementById('action-modal-{{ $booking->id }}').showModal()" class="bg-orange-600 hover:bg-orange-700 text-white text-xs font-bold px-3 py-1.5 rounded-lg cursor-pointer transition">
                                            Proses
                                        </button>

                                        <!-- Dialog Modal Proses Transaksi Centered -->
                                        <dialog id="action-modal-{{ $booking->id }}" class="backdrop:bg-slate-900/50 rounded-xl border border-slate-100 p-6 w-full max-w-sm bg-white shadow-2xl focus:outline-none fixed inset-0 m-auto text-left">
                                            <div class="flex justify-between items-center mb-3 pb-2 border-b border-slate-100">
                                                <h4 class="font-bold text-slate-900 text-sm">Proses Penyewaan</h4>
                                                <button onclick="document.getElementById('action-modal-{{ $booking->id }}').close()" class="text-slate-400 hover:text-slate-600 text-lg font-bold cursor-pointer">&times;</button>
                                            </div>
                                            <p class="text-xs text-slate-500 mb-3">Tentukan persetujuan sewa untuk {{ $booking->user->name }}.</p>
                                            
                                            <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="space-y-4">
                                                @csrf
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Admin (Opsional)</label>
                                                    <textarea name="admin_note" rows="2" placeholder="Contoh: Bukti transfer sesuai, lapangan A." class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg text-xs focus:outline-none"></textarea>
                                                </div>

                                                <div class="flex gap-2">
                                                    <!-- Action Setujui -->
                                                    <button type="submit" name="status" value="approved" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold py-2 rounded-lg cursor-pointer text-center">
                                                        Setujui
                                                    </button>
                                                    <!-- Action Tolak -->
                                                    <button type="submit" name="status" value="rejected" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold py-2 rounded-lg cursor-pointer text-center">
                                                        Tolak
                                                    </button>
                                                </div>
                                            </form>
                                        </dialog>
                                    </div>
                                @else
                                    <div class="text-left">
                                        <span class="text-xs text-slate-400 font-semibold block">Tindakan Selesai</span>
                                        @if($booking->admin_note)
                                            <span class="text-[10px] text-slate-500 italic block mt-0.5 max-w-[150px] truncate" title="{{ $booking->admin_note }}">Ket: {{ $booking->admin_note }}</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-slate-400">Tidak ada pengajuan pemesanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
