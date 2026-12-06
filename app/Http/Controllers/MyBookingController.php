<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class MyBookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['field', 'payment'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('booking.history', compact('bookings'));
    }
}