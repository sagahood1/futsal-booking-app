<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with([
            'booking.user',
            'booking.field'
        ])->latest()->paginate(10);

        return view(
            'admin.payments.index',
            compact('payments')
        );
    }

    public function proof(Payment $payment)
    {
        $disk = Storage::disk('local');
    
        abort_unless(
            $payment->bukti &&
            $disk->exists($payment->bukti),
            404
        );
    
        $root = config(
            'filesystems.disks.local.root',
            storage_path('app/private')
        );
    
        $path = $root . DIRECTORY_SEPARATOR . $payment->bukti;
    
        abort_unless(is_file($path), 404);
    
        return response()->file($path);
    }

    public function updateStatus(
        Request $request,
        Payment $payment
    ) {
        $data = $request->validate([
            'status' => 'required|in:verified,rejected'
        ]);

        DB::transaction(function () use ($payment, $data) {

            $payment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status !== 'pending') {
                abort(409, 'Pembayaran sudah diproses.');
            }

            $payment->status = $data['status'];
            $payment->save();

            if ($data['status'] === 'verified') {
                $payment->booking()->update([
                    'status' => 'confirmed'
                ]);
            }
        });

        return back()->with(
            'success',
            'Status pembayaran berhasil diperbarui.'
        );
    }
}