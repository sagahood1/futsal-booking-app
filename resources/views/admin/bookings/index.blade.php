
@extends('layouts.app')

@section('title', 'Kelola Booking')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Kelola Booking</h2>
        <span class="badge bg-primary">Admin</span>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Pelanggan</th>
                            <th>Lapangan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Total</th>
                            <th>Pembayaran</th>
                            <th>Status Booking</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($bookings as $booking)

                        <tr>
                            <td>{{ $bookings->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $booking->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ $booking->field->nama ?? '-' }}
                            </td>

                            <td>
                                {{ $booking->tanggal }}
                            </td>

                            <td>
                                {{ $booking->jam_mulai }}
                                -
                                {{ $booking->jam_selesai }}
                            </td>

                            <td>
                                Rp{{ number_format($booking->total_harga, 0, ',', '.') }}
                            </td>

                            <td>
                                @php
                                    $paymentStatus = $booking->payment->status ?? 'Belum dibayar';
                                @endphp

                                {{ $paymentStatus }}
                            </td>

                            <td>
                                {{ $booking->status }}
                            </td>

                            <td style="min-width: 150px;">

                                <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('PATCH')

                                    <select name="status" class="form-select form-select-sm mb-2">

                                        @if(($booking->payment->status ?? '') === 'verified')
                                            <option value="confirmed">Konfirmasi</option>
                                        @endif

                                        @if($booking->status === 'confirmed')
                                            <option value="completed">Selesai</option>
                                        @endif

                                        @if($booking->status !== 'completed')
                                            <option value="cancelled">Batalkan</option>
                                        @endif

                                    </select>

                                    <button type="submit" class="btn btn-primary btn-sm w-100">
                                        Simpan
                                    </button>

                                </form>

                            </td>
                        </tr>

                        @empty

                        <tr>
                            <td colspan="9" class="text-center">
                                Belum ada booking pelanggan.
                            </td>
                        </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{ $bookings->links() }}

        </div>
    </div>

</div>
@endsection
