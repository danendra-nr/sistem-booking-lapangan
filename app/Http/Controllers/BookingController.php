<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\Booking;
use App\Models\PaymentSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function dashboard()
    {
        $bookings = Booking::with(['field', 'paymentSetting'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.dashboard', compact('bookings'));
    }

    public function showForm(Request $request, Field $field)
    {
        $date = $request->query('date', date('Y-m-d'));
        
        // Ambil daftar booking yang disetujui atau pending pada tanggal tersebut untuk membantu user melihat slot terisi
        $bookedSlots = Booking::where('field_id', $field->id)
            ->where('booking_date', $date)
            ->whereIn('status', ['pending', 'approved'])
            ->get(['start_time', 'end_time']);

        $paymentSettings = PaymentSetting::where('is_active', true)->get();

        return view('user.booking_form', compact('field', 'date', 'bookedSlots', 'paymentSettings'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'payment_setting_id' => 'required|exists:payment_settings,id',
        ]);

        $field = Field::findOrFail($request->field_id);
        
        // Hitung durasi jam
        $start = strtotime($request->start_time);
        $end = strtotime($request->end_time);
        $hours = ($end - $start) / 3600;

        if ($hours <= 0) {
            return back()->withErrors(['end_time' => 'Waktu selesai harus setelah waktu mulai.'])->withInput();
        }

        // Cek bentrok dengan booking yang berstatus pending/approved
        $conflict = Booking::where('field_id', $field->id)
            ->where('booking_date', $request->booking_date)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function($query) use ($request) {
                $query->where(function($q) use ($request) {
                    $q->where('start_time', '<', $request->end_time)
                      ->where('end_time', '>', $request->start_time);
                });
            })->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'Lapangan sudah dipesan pada slot waktu tersebut. Silakan pilih waktu lain.'])->withInput();
        }

        $totalPrice = $hours * $field->price_per_hour;

        Booking::create([
            'user_id' => Auth::id(),
            'field_id' => $field->id,
            'booking_date' => $request->booking_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'total_price' => $totalPrice,
            'status' => 'pending',
            'payment_setting_id' => $request->payment_setting_id,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Booking berhasil diajukan! Silakan upload bukti pembayaran agar segera disetujui.');
    }

    public function uploadPayment(Request $request, Booking $booking)
    {
        // Pastikan booking milik user bersangkutan
        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('payment_proof')) {
            $path = $request->file('payment_proof')->store('payment_proofs', 'public');
            $booking->update([
                'payment_proof' => $path,
            ]);
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah. Menunggu konfirmasi admin.');
    }
}
