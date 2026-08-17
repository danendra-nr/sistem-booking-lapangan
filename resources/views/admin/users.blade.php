@extends('layouts.dashboard')

@section('title', 'Kelola User')

@section('content')
<div class="space-y-6">
    <!-- Header Admin -->
    <div class="pb-4 border-b border-slate-100">
        <h1 class="text-2xl font-bold text-slate-900">Kelola Pengguna</h1>
        <p class="text-sm text-slate-500 mt-1">Tambah, edit, atau hapus akun pengguna sistem.</p>
    </div>
    @if (session('success'))
        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-xl text-sm">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Form Tambah User Baru -->
        <div class="bg-white border border-slate-100 p-6 rounded-xl shadow-sm h-fit">
            <h3 class="font-bold text-slate-900 mb-4 pb-2 border-b border-slate-100">Tambah Pengguna</h3>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" required placeholder="Contoh: John Doe" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" required placeholder="Contoh: user@email.com" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label for="whatsapp" class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" id="whatsapp" required placeholder="Contoh: 081234567890" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label for="role" class="block text-sm font-semibold text-slate-700 mb-1">Role</label>
                    <select name="role" id="role" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                </div>
                <button type="submit" class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 rounded-lg text-sm transition cursor-pointer">
                    Simpan Pengguna
                </button>
            </form>
        </div>

        <!-- Daftar User -->
        <div class="lg:col-span-2 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($users as $userItem)
                    <div class="bg-white border border-slate-100 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-3">
                                <span class="font-bold text-slate-900 text-lg">{{ $userItem->name }}</span>
                                @if($userItem->role === 'admin')
                                    <span class="bg-orange-50 text-orange-600 text-xs font-bold uppercase px-2 py-0.5 rounded border border-orange-100">Admin</span>
                                @else
                                    <span class="bg-slate-50 text-slate-500 text-xs font-bold uppercase px-2 py-0.5 rounded border border-slate-100">User</span>
                                @endif
                            </div>
                            <div class="text-sm text-slate-600 space-y-1">
                                <p><span class="text-slate-400">Email:</span> {{ $userItem->email }}</p>
                                <p><span class="text-slate-400">WhatsApp:</span> {{ $userItem->whatsapp }}</p>
                            </div>
                        </div>

                        <div class="bg-slate-50 px-6 py-3 border-t border-slate-50 flex justify-end gap-2">
                            <!-- Tombol Pemicu Modal Edit -->
                            <button onclick="document.getElementById('edit-modal-{{ $userItem->id }}').showModal()" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-3 py-1.5 rounded-lg cursor-pointer transition">
                                Edit
                            </button>

                            <!-- Modal Dialog Edit User -->
                            <dialog id="edit-modal-{{ $userItem->id }}" class="backdrop:bg-slate-900/50 rounded-xl border border-slate-100 p-6 w-full max-w-md bg-white shadow-2xl focus:outline-none fixed inset-0 m-auto">
                                <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-100">
                                    <h3 class="font-bold text-slate-900 text-lg">Edit Pengguna</h3>
                                    <button onclick="document.getElementById('edit-modal-{{ $userItem->id }}').close()" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
                                </div>

                                <form action="{{ route('admin.users.update', $userItem->id) }}" method="POST" class="space-y-4">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                                        <input type="text" name="name" value="{{ $userItem->name }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                                        <input type="email" name="email" value="{{ $userItem->email }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nomor WhatsApp</label>
                                        <input type="text" name="whatsapp" value="{{ $userItem->whatsapp }}" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Role</label>
                                        <select name="role" required class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                            <option value="user" {{ $userItem->role === 'user' ? 'selected' : '' }}>User</option>
                                            <option value="admin" {{ $userItem->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Password Baru (Opsional)</label>
                                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                                        <input type="password" name="password_confirmation" placeholder="Ulangi password baru" class="w-full px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:border-orange-500">
                                    </div>
                                    <div class="flex gap-2 pt-2">
                                        <button type="button" onclick="document.getElementById('edit-modal-{{ $userItem->id }}').close()" class="flex-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold py-2.5 rounded-lg cursor-pointer text-center">
                                            Batal
                                        </button>
                                        <button type="submit" class="flex-1 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold py-2.5 rounded-lg cursor-pointer text-center">
                                            Simpan Perubahan
                                        </button>
                                    </div>
                                </form>
                            </dialog>

                            @if($userItem->id !== auth()->id())
                                <form action="{{ route('admin.users.delete', $userItem->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-rose-50 text-rose-600 border border-rose-100 hover:bg-rose-100 text-xs font-bold px-3 py-1.5 rounded-lg transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @else
                                <span class="text-xs text-slate-400 px-3 py-1.5">Akun Anda</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
