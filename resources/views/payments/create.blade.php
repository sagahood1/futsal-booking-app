
@extends('layouts.app')

@section('title', 'Pembayaran Booking Futsal')

@section('content')

<style>
    .payment-page {
        max-width: 1100px;
        margin: auto;
    }

    .payment-title {
        color: #14532d;
        font-weight: 800;
    }

    .payment-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
    }

    .field-photo {
        width: 100%;
        height: 230px;
        object-fit: cover;
    }

    .payment-section {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 15px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .transfer-box {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        padding: 20px;
    }

    .total-box {
        background: #14532d;
        color: white;
        border-radius: 15px;
        padding: 22px;
    }

    .upload-box {
        border: 2px dashed #86b99a;
        border-radius: 14px;
        padding: 25px;
        text-align: center;
        background: #f8fff9;
    }

    .btn-payment {
        background: #15803d;
        color: white;
        padding: 14px;
        border: none;
        border-radius: 10px;
        font-weight: bold;
    }

    .btn-payment:hover {
        background: #14532d;
        color: white;
    }

    #preview {
        max-width: 100%;
        max-height: 250px;
        border-radius: 12px;
        margin-top: 15px;
    }
</style>

<div class="payment-page">

    <!-- JUDUL -->
    <div class="mb-4">

        <span class="badge bg-success mb-2">
            PEMBAYARAN
        </span>

        <h2 class="payment-title">
            Selesaikan Pembayaran
        </h2>

        <p class="text-muted">
            Silakan periksa detail pesanan dan lakukan pembayaran
            untuk menyelesaikan booking lapangan Anda.
        </p>

    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">

            <strong>Pembayaran gagal dikirim!</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <div class="row g-4">

        <!-- DETAIL PESANAN -->
        <div class="col-lg-5">

            <div class="card payment-card shadow-sm mb-4">

                @if($booking->field->gambar)

                    <img
                        src="{{ asset($booking->field->gambar) }}"
                        class="field-photo"
                        alt="{{ $booking->field->nama }}"
                    >

                @else

                    <div class="bg-success text-white text-center p-5">
                        <h3>Lapangan Futsal</h3>
                    </div>

                @endif

                <div class="card-body p-4">

                    <span class="badge bg-success mb-2">
                        Detail Pesanan
                    </span>

                    <h4 class="fw-bold">
                        {{ $booking->field->nama }}
                    </h4>

                    <p class="text-muted">
                        {{ $booking->field->jenis }}
                    </p>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">

                        <span class="text-muted">
                            Nomor Booking
                        </span>

                        <strong>
                            #{{ $booking->id }}
                        </strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span class="text-muted">
                            Tanggal
                        </span>

                        <strong>
                            {{ date('d-m-Y', strtotime($booking->tanggal)) }}
                        </strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span class="text-muted">
                            Jam Bermain
                        </span>

                        <strong>
                            {{ $booking->jam_mulai }}
                            - {{ $booking->jam_selesai }}
                        </strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span class="text-muted">
                            Harga per Jam
                        </span>

                        <strong>
                            Rp{{ number_format(
                                $booking->field->harga_per_jam,
                                0, ',', '.'
                            ) }}
                        </strong>

                    </div>

                    <hr>

                    <div class="total-box">

                        <span class="small">
                            Total Pembayaran
                        </span>

                        <h2 class="fw-bold mb-0">
                            Rp{{ number_format(
                                $booking->total_harga,
                                0, ',', '.'
                            ) }}
                        </h2>

                    </div>

                </div>

            </div>

            <div class="alert alert-info">
                <strong>Informasi:</strong>
                Booking Anda masih menunggu konfirmasi pembayaran
                dari admin.
            </div>

        </div>

        <!-- FORM PEMBAYARAN -->
        <div class="col-lg-7">

            <div class="card payment-card shadow-sm">

                <div class="card-body p-4">

                    <h4 class="fw-bold mb-2">
                        Metode Pembayaran
                    </h4>

                    <p class="text-muted">
                        Lakukan pembayaran melalui transfer bank.
                    </p>

                    <!-- INFORMASI BANK -->
                    <div class="payment-section">

                        <h5 class="fw-bold mb-3">
                            Informasi Rekening
                        </h5>

                        <div class="transfer-box">

                            <span class="badge bg-success mb-2">
                                TRANSFER BANK
                            </span>

                            <h5 class="fw-bold">
                                BANK BCA
                            </h5>

                            <p class="text-muted mb-1">
                                Nomor Rekening
                            </p>

                            <div class="d-flex justify-content-between align-items-center">

                                <h4 class="fw-bold mb-0">
                                    3174051012023
                                </h4>

                            </div>

                            <hr>

                            <p class="mb-1 text-muted">
                                Atas Nama
                            </p>

                            <strong>
                               AHMAD WIRA
                            </strong>

                        </div>

                        <div class="alert alert-warning mt-3 mb-0 small">

                            Pastikan jumlah transfer sesuai dengan
                            total pembayaran yang tertera.

                        </div>

                    </div>

                    <!-- FORM UPLOAD -->
                    <div class="payment-section">

                        <h5 class="fw-bold mb-3">
                            Upload Bukti Pembayaran
                        </h5>

                        <form
                            action="{{ route('payments.store', $booking) }}"
                            method="POST"
                            enctype="multipart/form-data">

                            @csrf

                            <input
                                type="hidden"
                                name="metode"
                                value="transfer_bank"
                            >

                            <div class="upload-box">

                                <div class="mb-3">

                                    <span style="font-size: 40px;">
                                        📤
                                    </span>

                                    <h6 class="fw-bold">
                                        Pilih Bukti Transfer
                                    </h6>

                                    <p class="text-muted small">
                                        Format JPG, JPEG, PNG atau WEBP.
                                        Maksimal 2 MB.
                                    </p>

                                </div>

                                <input
                                    type="file"
                                    name="bukti"
                                    id="bukti"
                                    class="form-control"
                                    accept=".jpg,.jpeg,.png,.webp"
                                    required
                                >

                                <img
                                    id="preview"
                                    src=""
                                    alt="Preview Bukti Pembayaran"
                                    style="display:none;"
                                >

                            </div>

                            @error('bukti')
                                <div class="text-danger mt-2">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="form-check mt-3 mb-4">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    id="persetujuan"
                                    required
                                >

                                <label
                                    class="form-check-label small"
                                    for="persetujuan">

                                    Saya memastikan bukti transfer
                                    yang diunggah sudah benar.

                                </label>

                            </div>

                            <button
                                type="submit"
                                class="btn btn-payment w-100">

                                Kirim Bukti Pembayaran →

                            </button>

                        </form>

                    </div>

                    <div class="text-center text-muted small">

                        <p>
                            Pembayaran akan diperiksa oleh admin
                            setelah bukti transfer dikirim.
                        </p>

                        <a
                            href="{{ route('booking.history') }}"
                            class="text-success">

                            Lihat Riwayat Booking

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- PREVIEW GAMBAR BUKTI -->
<script>

    const inputBukti = document.getElementById('bukti');

    const preview = document.getElementById('preview');

    inputBukti.addEventListener('change', function () {

        const file = this.files[0];

        if (!file) {
            preview.style.display = 'none';
            preview.src = '';
            return;
        }

        if (!file.type.startsWith('image/')) {
            alert('Silakan pilih file gambar.');
            this.value = '';
            preview.style.display = 'none';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran gambar maksimal 2 MB.');
            this.value = '';
            preview.style.display = 'none';
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';

    });

</script>

@endsection
