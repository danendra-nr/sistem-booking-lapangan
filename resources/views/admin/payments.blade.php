@extends('layouts.dashboard')

@section('title', 'Kelola Metode Pembayaran')

@section('content')
<div class="space-y-6">
    
    <!-- Header Admin -->
    <div class="md:flex md:items-center md:justify-between mb-8 pb-4 border-b border-slate-100">
        <div class="flex-grow">
            <h1 class="text-2xl font-bold text-slate-900">Kelola Metode Pembayaran</h1>
            <p class="text-sm text-slate-500 mt-1">Konfigurasi rekening tujuan pembayaran manual untuk pelanggan.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Form Tambah/Ubah Metode Pembayaran -->
        <div class="bg-white border border-slate-100 p-6 rounded-xl shadow-sm h-fit">
            <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Tambah Metode Pembayaran</h3>
            
            <form action="{{ route('admin.payments.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="payment_type" class="block text-sm font-semibold text-slate-700 mb-1">Tipe Pembayaran</label>
                    <select name="payment_type" id="payment_type" required onchange="togglePaymentFields(this.value)" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                        <option value="transfer">Transfer Rekening / E-Wallet</option>
                        <option value="qris">Gambar QRIS</option>
                    </select>
                </div>
                <div>
                    <label for="provider_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Provider / Bank</label>
                    <input type="text" name="provider_name" id="provider_name" required placeholder="Contoh: Bank Mandiri, DANA, ShopeePay" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                </div>
                <div id="transfer_fields">
                    <label for="account_number" class="block text-sm font-semibold text-slate-700 mb-1">Nomor Rekening / No. HP</label>
                    <input type="text" name="account_number" id="account_number" required placeholder="Contoh: 182390812903" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                </div>
                <div id="qris_fields" class="hidden">
                    <label for="qris_image" class="block text-sm font-semibold text-slate-700 mb-1">Upload Gambar QRIS</label>
                    <input type="file" name="qris_image" id="qris_image" accept="image/*" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                </div>
                <div>
                    <label for="account_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Pemilik Rekening / E-Wallet</label>
                    <input type="text" name="account_name" id="account_name" placeholder="Contoh: CV ARENA SPORT" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500 focus:ring-1 focus:ring-orange-500">
                </div>
                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 rounded-lg text-sm transition cursor-pointer">
                    Tambah Metode
                </button>
            </form>
        </div>

        <!-- Daftar Metode Pembayaran Aktif -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($payments as $payment)
                @php
                    $isQris = str_starts_with($payment->account_number, 'payments/');
                @endphp
                <div class="bg-white border border-slate-100 p-6 rounded-xl shadow-sm flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-slate-900 text-lg">{{ $payment->provider_name }}</h4>
                            <span class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $payment->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-100' : 'bg-slate-100 text-slate-500' }}">
                                {{ $payment->is_active ? 'Aktif' : 'Non-aktif' }}
                            </span>
                        </div>
                        @if($isQris)
                            <div class="mt-2">
                                <span class="text-xs text-slate-400 block mb-1">Gambar QRIS:</span>
                                <a href="{{ asset('storage/' . $payment->account_number) }}" target="_blank" class="inline-block border border-slate-100 rounded-lg overflow-hidden p-1 bg-slate-50 hover:bg-slate-100 transition">
                                    <img src="{{ asset('storage/' . $payment->account_number) }}" alt="QRIS" class="h-16 w-16 object-contain">
                                </a>
                            </div>
                        @else
                            <p class="text-sm text-slate-600 mt-1 font-mono">No. Rek: {{ $payment->account_number }}</p>
                        @endif
                        @if($payment->account_name)
                            <p class="text-xs text-slate-400 mt-0.5">Atas Nama: {{ $payment->account_name }}</p>
                        @endif
                    </div>

                    <!-- Menu Update & Hapus -->
                    <div class="flex gap-2">
                        <!-- Tombol Edit Modal Dialog -->
                        <button onclick="document.getElementById('edit-pay-modal-{{ $payment->id }}').showModal()" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-3 py-2 rounded-lg cursor-pointer transition">
                            Edit
                        </button>

                        <!-- Modal Dialog Edit Pembayaran (Centered dengan m-auto) -->
                        <dialog id="edit-pay-modal-{{ $payment->id }}" class="backdrop:bg-slate-900/50 rounded-xl border border-slate-100 p-6 w-full max-w-md bg-white shadow-2xl focus:outline-none fixed inset-0 m-auto text-left">
                            <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
                                <h3 class="font-bold text-slate-900 text-lg">Edit Metode Pembayaran</h3>
                                <button onclick="document.getElementById('edit-pay-modal-{{ $payment->id }}').close()" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                            </div>
                            
                            <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="is_active" value="{{ $payment->is_active }}">
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe Pembayaran</label>
                                    <select name="payment_type" onchange="toggleEditPaymentFields(this.value, {{ $payment->id }})" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                        <option value="transfer" {{ !$isQris ? 'selected' : '' }}>Transfer Rekening / E-Wallet</option>
                                        <option value="qris" {{ $isQris ? 'selected' : '' }}>Gambar QRIS</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Provider / Bank</label>
                                    <input type="text" name="provider_name" value="{{ $payment->provider_name }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                </div>
                                <div id="edit_transfer_fields_{{ $payment->id }}" class="{{ $isQris ? 'hidden' : '' }}">
                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor Rekening / No. HP</label>
                                    <input type="text" name="account_number" id="edit_account_number_{{ $payment->id }}" value="{{ !$isQris ? $payment->account_number : '' }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                </div>
                                <div id="edit_qris_fields_{{ $payment->id }}" class="{{ !$isQris ? 'hidden' : '' }}">
                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Upload Gambar QRIS Baru (Opsional)</label>
                                    <input type="file" name="qris_image" accept="image/*" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                    @if($isQris)
                                        <span class="text-xs text-slate-400 mt-1 block">QRIS saat ini:</span>
                                        <img src="{{ asset('storage/' . $payment->account_number) }}" alt="QRIS" class="w-32 h-32 object-contain mt-2 border border-slate-100 rounded-lg">
                                    @endif
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Pemilik Rekening</label>
                                    <input type="text" name="account_name" value="{{ $payment->account_name }}" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                </div>
                                <div class="flex gap-2 pt-2">
                                    <button type="button" onclick="document.getElementById('edit-pay-modal-{{ $payment->id }}').close()" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold py-2.5 rounded-lg cursor-pointer text-center">
                                        Batal
                                    </button>
                                    <button type="submit" class="flex-1 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold py-2.5 rounded-lg cursor-pointer text-center">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </dialog>

                        <!-- Form Toggle Status Keaktifan -->
                        <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="payment_type" value="{{ $isQris ? 'qris' : 'transfer' }}">
                            <input type="hidden" name="provider_name" value="{{ $payment->provider_name }}">
                            <input type="hidden" name="account_number" value="{{ $payment->account_number }}">
                            <input type="hidden" name="account_name" value="{{ $payment->account_name }}">
                            <input type="hidden" name="is_active" value="{{ $payment->is_active ? 0 : 1 }}">
                            <button type="submit" class="border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs font-bold px-3 py-2 rounded-lg transition cursor-pointer">
                                {{ $payment->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.payments.delete', $payment->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus metode pembayaran ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-rose-50 text-rose-600 border border-rose-100 hover:bg-rose-100 text-xs font-bold px-3 py-2 rounded-lg transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    function togglePaymentFields(val) {
        const transferFields = document.getElementById('transfer_fields');
        const qrisFields = document.getElementById('qris_fields');
        const accNumberInput = document.getElementById('account_number');
        
        if (val === 'qris') {
            transferFields.classList.add('hidden');
            qrisFields.classList.remove('hidden');
            accNumberInput.removeAttribute('required');
        } else {
            transferFields.classList.remove('hidden');
            qrisFields.classList.add('hidden');
            accNumberInput.setAttribute('required', 'required');
        }
    }

    function toggleEditPaymentFields(val, id) {
        const transferFields = document.getElementById('edit_transfer_fields_' + id);
        const qrisFields = document.getElementById('edit_qris_fields_' + id);
        const accNumberInput = document.getElementById('edit_account_number_' + id);
        
        if (val === 'qris') {
            transferFields.classList.add('hidden');
            qrisFields.classList.remove('hidden');
            if (accNumberInput) accNumberInput.removeAttribute('required');
        } else {
            transferFields.classList.remove('hidden');
            qrisFields.classList.add('hidden');
            if (accNumberInput) accNumberInput.setAttribute('required', 'required');
        }
    }
</script>
@endsection
