<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\Booking;
use App\Models\PaymentSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard Admin: Verifikasi Booking
    public function dashboard(Request $request)
    {
        $status = $request->query('status');
        $query = Booking::with(['user', 'field', 'paymentSetting'])->orderBy('created_at', 'desc');

        if ($status) {
            $query->where('status', $status);
        }

        $bookings = $query->get();

        return view('admin.dashboard', compact('bookings', 'status'));
    }

    public function updateBookingStatus(Request $request, Booking $booking)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_note' => 'nullable|string',
        ]);

        $booking->update([
            'status' => $request->status,
            'admin_note' => $request->admin_note,
        ]);

        return back()->with('success', 'Status pesanan berhasil diperbarui menjadi ' . ($request->status === 'approved' ? 'Disetujui' : 'Ditolak') . '.');
    }

    // Kelola Metode Pembayaran (CRUD)
    public function payments()
    {
        $payments = PaymentSetting::all();
        return view('admin.payments', compact('payments'));
    }

    public function storePayment(Request $request)
    {
        $request->validate([
            'provider_name' => 'required|string|max:255',
            'payment_type' => 'required|in:transfer,qris',
            'account_number' => 'required_if:payment_type,transfer|nullable|string',
            'account_name' => 'nullable|string|max:255',
            'qris_image' => 'required_if:payment_type,qris|nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['provider_name', 'account_name']);
        $data['is_active'] = true;

        if ($request->payment_type === 'qris') {
            if ($request->hasFile('qris_image')) {
                $data['account_number'] = $request->file('qris_image')->store('payments', 'public');
            } else {
                return back()->withErrors(['qris_image' => 'Gambar QRIS wajib diunggah untuk tipe pembayaran QRIS.'])->withInput();
            }
        } else {
            $data['account_number'] = $request->account_number;
        }

        PaymentSetting::create($data);

        return back()->with('success', 'Metode pembayaran baru berhasil ditambahkan.');
    }

    public function updatePayment(Request $request, PaymentSetting $payment)
    {
        $request->validate([
            'provider_name' => 'required|string|max:255',
            'payment_type' => 'required|in:transfer,qris',
            'account_number' => 'required_if:payment_type,transfer|nullable|string',
            'account_name' => 'nullable|string|max:255',
            'qris_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'required|boolean',
        ]);

        $data = $request->only(['provider_name', 'account_name', 'is_active']);

        if ($request->payment_type === 'qris') {
            if ($request->hasFile('qris_image')) {
                $data['account_number'] = $request->file('qris_image')->store('payments', 'public');
            } else {
                $data['account_number'] = $payment->account_number;
            }
        } else {
            $data['account_number'] = $request->account_number;
        }

        $payment->update($data);

        return back()->with('success', 'Metode pembayaran berhasil diperbarui.');
    }

    public function deletePayment(PaymentSetting $payment)
    {
        $payment->delete();
        return back()->with('success', 'Metode pembayaran berhasil dihapus.');
    }

    // Kelola Lapangan (CRUD)
    public function fields()
    {
        $fields = Field::all();
        return view('admin.fields', compact('fields'));
    }

    public function storeField(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:futsal,badminton,basket,tenis,lainnya',
            'price_per_hour' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'type', 'price_per_hour', 'description']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('fields', 'public');
        }

        Field::create($data);

        return back()->with('success', 'Lapangan baru berhasil ditambahkan.');
    }

    public function updateField(Request $request, Field $field)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:futsal,badminton,basket,tenis,lainnya',
            'price_per_hour' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['name', 'type', 'price_per_hour', 'description']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('fields', 'public');
        }

        $field->update($data);

        return back()->with('success', 'Detail lapangan berhasil diperbarui.');
    }

    public function deleteField(Field $field)
    {
        $field->delete();
        return back()->with('success', 'Lapangan berhasil dihapus dari sistem.');
    }

    // Tampilan Menu Pengaturan Web
    public function settings()
    {
        $appNameSetting = \App\Models\Setting::where('key', 'app_name')->first();
        $appNameVal = $appNameSetting ? $appNameSetting->value : 'ArenaBooking';

        $contactPhoneSetting = \App\Models\Setting::where('key', 'contact_phone')->first();
        $contactPhoneVal = $contactPhoneSetting ? $contactPhoneSetting->value : '';

        return view('admin.settings', compact('appNameVal', 'contactPhoneVal'));
    }

    // Kelola User (CRUD)
    public function users()
    {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'whatsapp' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:user,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'whatsapp' => 'required|string|max:20',
            'role' => 'required|in:user,admin',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        // Prevent admin from changing their own role to user
        if ($user->id === auth()->id() && $request->role === 'user') {
            return back()->withErrors(['role' => 'Anda tidak dapat mengubah role sendiri menjadi user.'])->withInput();
        }

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'role' => $request->role,
        ]);

        if ($request->filled('password')) {
            $user->password = $request->password; // auto-hashed via cast
            $user->save();
        }

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function deleteUser(User $user)
    {
        // Prevent self-deletion
        if ($user->id === auth()->id()) {
            return back()->withErrors(['delete' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    // Update Pengaturan Web
    public function updateSettings(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:255',
            'contact_phone' => 'nullable|string|max:20',
        ]);

        \App\Models\Setting::updateOrCreate(
            ['key' => 'app_name'],
            ['value' => $request->app_name]
        );

        \App\Models\Setting::updateOrCreate(
            ['key' => 'contact_phone'],
            ['value' => $request->contact_phone]
        );

        return back()->with('success', 'Pengaturan website berhasil diperbarui.');
    }
}
