@extends('layouts.app')

@section('title', 'Riwayat Booking')

@section('content')

<h2 class="mb-4">Riwayat Pemesanan Saya</h2>

<div class="card shadow-sm border-0">

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered">

                <thead class="table-success">
                    <tr>
                        <th>Lapangan</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Total</th>
                        <th>Status Booking</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($bookings as $booking)

                    <tr>

                        <td>{{ $booking->field->nama }}</td>

                        <td>{{ $booking->tanggal }}</td>

                        <td>
                            {{ $booking->jam_mulai }}
                            -
                            {{ $booking->jam_selesai }}
                        </td>

                        <td>
                            Rp{{ number_format(
                                $booking->total_harga, 0, ',', '.'
                            ) }}
                        </td>

                        <td>{{ $booking->status }}</td>

                        <td>
                            {{ $booking->payment?->status ?? 'Belum bayar' }}
                        </td>

                        <td>
                            @if(
                                !$booking->payment ||
                                $booking->payment->status === 'rejected'
                            )
                                @if($booking->status === 'pending')
                                    <a class="btn btn-success btn-sm"
                                       href="{{ route('payments.create', $booking) }}">
                                        Bayar
                                    </a>
                                @endif
                            @else
                                <span class="text-muted">Terkirim</span>
                            @endif
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada riwayat booking.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{ $bookings->links() }}

    </div>

</div>

@endsection