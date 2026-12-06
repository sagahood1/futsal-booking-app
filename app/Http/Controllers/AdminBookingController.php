<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with([
            'user',
            'field',
            'payment'
        ])->latest()->paginate(15);

        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $data = $request->validate([
            'status' => 'required|in:confirmed,cancelled,completed',
        ]);

        $booking->load('payment');

        if (
            $data['status'] === 'confirmed' &&
            $booking->payment?->status !== 'verified'
        ) {
            return back()->withErrors([
                'status' => 'Booking hanya bisa dikonfirmasi jika pembayaran sudah diverifikasi.'
            ]);
        }

        if (
            $data['status'] === 'completed' &&
            $booking->status !== 'confirmed'
        ) {
            return back()->withErrors([
                'status' => 'Booking harus dikonfirmasi terlebih dahulu.'
            ]);
        }

        if ($booking->status === 'completed') {
            return back()->withErrors([
                'status' => 'Booking yang sudah selesai tidak bisa diubah.'
            ]);
        }

        $booking->update([
            'status' => $data['status']
        ]);

        return back()->with(
            'success',
            'Status booking berhasil diperbarui.'
        );
    }
}
