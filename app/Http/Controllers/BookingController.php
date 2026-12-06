<?php

namespace App\Http\Controllers;

use App\Models\Field;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create($id)
    {
        $field = Field::findOrFail($id);

        return view('booking.create', compact('field'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'field_id' => 'required|exists:fields,id',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ]);

        $field = Field::findOrFail($request->field_id);

        $bentrok = Booking::where('field_id', $field->id)
            ->where('tanggal', $request->tanggal)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('jam_mulai', '<', $request->jam_selesai)
            ->where('jam_selesai', '>', $request->jam_mulai)
            ->exists();

        if ($bentrok) {
            return back()->withErrors([
                'jadwal' => 'Jadwal lapangan sudah dipesan.'
            ])->withInput();
        }

        $mulai = strtotime($request->jam_mulai);
        $selesai = strtotime($request->jam_selesai);

        $durasi = ($selesai - $mulai) / 3600;

        $total = $durasi * $field->harga_per_jam;

        $booking = Booking::create([
            'user_id' => auth()->id(),
            'field_id' => $field->id,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'total_harga' => $total,
            'status' => 'pending',
        ]);
        
        return redirect()->route('payments.create', $booking)
            ->with('success', 'Booking berhasil! Silakan lakukan pembayaran.');
    }
}