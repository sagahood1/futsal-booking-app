<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function create(Booking $booking)
    {
        abort_unless(
            $booking->user_id === auth()->id(),
            403
        );

        $booking->load('field');

        return view('payments.create', compact('booking'));
    }

    public function store(Request $request, Booking $booking)
    {
        abort_unless(
            $booking->user_id === auth()->id(),
            403
        );

        if ($booking->status !== 'pending') {
            abort(409, 'Booking tidak dapat dibayar.');
        }

        $existing = $booking->payment;

        if ($existing && $existing->status !== 'rejected') {
            return back()->withErrors([
                'bukti' => 'Pembayaran sudah dikirim atau diverifikasi.'
            ]);
        }

        $data = $request->validate([
            'metode' => 'required|in:transfer_bank',
            'bukti' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($existing?->bukti) {
            Storage::disk('local')->delete($existing->bukti);
        }

        $path = $request->file('bukti')
            ->store('payment-proofs', 'local');

        Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'metode' => $data['metode'],
                'bukti' => $path,
                'jumlah' => $booking->total_harga,
                'status' => 'pending',
            ]
        );

        return redirect()
            ->route('booking.history')
            ->with('success', 'Bukti pembayaran berhasil dikirim.');
    }
}