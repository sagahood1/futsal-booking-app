<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\Booking;
use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $totalField = Field::count();

        $totalBooking = Booking::count();

        $totalUser = User::count();

        $bookings = Booking::with(['user', 'field'])
            ->latest()
            ->get();

        return view('admin.dashboard', compact(
            'totalField',
            'totalBooking',
            'totalUser',
            'bookings'
        ));
    }
}