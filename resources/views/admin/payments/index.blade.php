
@extends('layouts.app')

@section('title', 'Kelola Pembayaran')

@section('content')
<div class="container py-4">

    <h3 class="mb-4">Kelola Pembayaran</h3>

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

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pelanggan</th>
                    <th>Lapangan</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($payments as $payment)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $payment->booking->user->name ?? '-' }}</td>
                        <td>{{ $payment->booking->field->nama ?? '-' }}</td>
                        <td>
                            Rp{{ number_format($payment->jumlah, 0, ',', '.') }}
                        </td>
                        <td>{{ $payment->metode }}</td>
                        <td>
                            @if($payment->bukti)
                                <a href="{{ route('admin.payments.proof', $payment->id) }}"
                                   target="_blank">
                                    Lihat Bukti
                                </a>
                            @else
                                Tidak ada
                            @endif
                        </td>
                        <td>{{ ucfirst($payment->status) }}</td>
                        <td>
                            @if($payment->status === 'pending')
                                <form action="{{ route('admin.payments.update', $payment->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('PATCH')

                                    <button name="status"
                                            value="verified"
                                            class="btn btn-success btn-sm mb-1">
                                        Verifikasi
                                    </button>

                                    <button name="status"
                                            value="rejected"
                                            class="btn btn-danger btn-sm">
                                        Tolak
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $payments->links() }}

</div>
@endsection
