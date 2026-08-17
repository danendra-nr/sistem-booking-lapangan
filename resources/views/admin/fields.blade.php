@extends('layouts.dashboard')

@section('title', 'Kelola Lapangan')

@section('content')
<div class="space-y-6">
    
    <!-- Header Admin -->
    <div class="md:flex md:items-center md:justify-between mb-8 pb-4 border-b border-slate-100">
        <div class="flex-grow">
            <h1 class="text-2xl font-bold text-slate-900">Kelola Lapangan Olahraga</h1>
            <p class="text-sm text-slate-500 mt-1">Tambahkan lapangan baru atau edit status tarif sewa lapangan.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Form Tambah Lapangan Baru -->
        <div class="bg-white border border-slate-100 p-6 rounded-xl shadow-sm h-fit">
            <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Tambah Lapangan</h3>
            
            <form action="{{ route('admin.fields.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lapangan</label>
                    <input type="text" name="name" id="name" required placeholder="Contoh: Lapangan Futsal C" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label for="type" class="block text-sm font-semibold text-slate-700 mb-1">Tipe Cabang Olahraga</label>
                    <select name="type" id="type" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                        <option value="futsal">Futsal</option>
                        <option value="badminton">Badminton</option>
                        <option value="basket">Basket</option>
                        <option value="tenis">Tenis</option>
                        <option value="lainnya">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label for="price_per_hour" class="block text-sm font-semibold text-slate-700 mb-1">Harga Sewa Per Jam (Rupiah)</label>
                    <input type="number" name="price_per_hour" id="price_per_hour" required placeholder="Contoh: 150000" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="description" id="description" rows="3" placeholder="Informasi fasilitas lapangan..." class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500"></textarea>
                </div>
                <div>
                    <label for="image" class="block text-sm font-semibold text-slate-700 mb-1">Foto Lapangan (Opsional)</label>
                    <input type="file" name="image" id="image" class="w-full text-xs text-slate-500 border border-slate-200 rounded-lg px-2 py-2 bg-white">
                </div>
                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 rounded-lg text-sm transition cursor-pointer">
                    Simpan Lapangan
                </button>
            </form>
        </div>

        <!-- Daftar Lapangan yang Terdaftar -->
        <div class="lg:col-span-2 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($fields as $field)
                    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between">
                        <div class="p-6">
                            <span class="bg-orange-50 text-orange-600 text-xs font-bold uppercase px-2 py-0.5 rounded border border-orange-100 inline-block mb-3">
                                {{ $field->type }}
                            </span>
                            <h4 class="font-bold text-slate-900 text-lg">{{ $field->name }}</h4>
                            <p class="text-xs text-slate-400 mt-1 line-clamp-2">{{ $field->description ?? 'Tidak ada deskripsi.' }}</p>
                            <div class="mt-4 pt-4 border-t border-slate-50">
                                <span class="text-xs text-slate-400 block">Tarif Sewa:</span>
                                <span class="font-extrabold text-orange-600">Rp {{ number_format($field->price_per_hour, 0, ',', '.') }} / Jam</span>
                            </div>
                        </div>

                        <div class="bg-slate-50 px-6 py-3 border-t border-slate-50 flex justify-end gap-2">
                            <!-- Tombol Pemicu Modal Dialog HTML5 -->
                            <button onclick="document.getElementById('edit-modal-{{ $field->id }}').showModal()" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-3 py-1.5 rounded-lg cursor-pointer transition">
                                Edit
                            </button>

                            <!-- Modal Dialog (Gaya Clean White-Orange, Centered dengan m-auto) -->
                            <dialog id="edit-modal-{{ $field->id }}" class="backdrop:bg-slate-900/50 rounded-xl border border-slate-100 p-6 w-full max-w-md bg-white shadow-2xl focus:outline-none fixed inset-0 m-auto">
                                <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
                                    <h3 class="font-bold text-slate-900 text-lg">Edit Detail Lapangan</h3>
                                    <button onclick="document.getElementById('edit-modal-{{ $field->id }}').close()" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                                </div>
                                
                                <form action="{{ route('admin.fields.update', $field->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lapangan</label>
                                        <input type="text" name="name" value="{{ $field->name }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tipe Cabang Olahraga</label>
                                        <select name="type" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                            <option value="futsal" {{ $field->type === 'futsal' ? 'selected' : '' }}>Futsal</option>
                                            <option value="badminton" {{ $field->type === 'badminton' ? 'selected' : '' }}>Badminton</option>
                                            <option value="basket" {{ $field->type === 'basket' ? 'selected' : '' }}>Basket</option>
                                            <option value="tenis" {{ $field->type === 'tenis' ? 'selected' : '' }}>Tenis</option>
                                            <option value="lainnya" {{ $field->type === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Harga per Jam</label>
                                        <input type="number" name="price_per_hour" value="{{ (int)$field->price_per_hour }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
                                        <textarea name="description" rows="3" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">{{ $field->description }}</textarea>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Lapangan (Pilih jika ingin mengganti)</label>
                                        <input type="file" name="image" class="w-full text-xs text-slate-500 border border-slate-200 rounded-lg px-2 py-2 bg-white">
                                        @if($field->image)
                                            <span class="text-xs text-slate-400 mt-1 block">Foto saat ini: <a href="{{ asset('storage/' . $field->image) }}" target="_blank" class="text-orange-600 font-semibold hover:underline">Lihat Foto</a></span>
                                        @endif
                                    </div>
                                    <div class="flex gap-2 pt-2">
                                        <button type="button" onclick="document.getElementById('edit-modal-{{ $field->id }}').close()" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold py-2.5 rounded-lg cursor-pointer text-center">
                                            Batal
                                        </button>
                                        <button type="submit" class="flex-1 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold py-2.5 rounded-lg cursor-pointer text-center">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </dialog>

                            <form action="{{ route('admin.fields.delete', $field->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus lapangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bg-rose-50 text-rose-600 border border-rose-100 hover:bg-rose-100 text-xs font-bold px-3 py-1.5 rounded-lg transition cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
