
@extends('layouts.app')

@section('title', 'Booking Lapangan Futsal')

@section('content')

<style>
    .booking-page {
        max-width: 1100px;
        margin: auto;
    }

    .booking-heading {
        color: #14532d;
        font-weight: 800;
    }

    .field-image {
        width: 100%;
        height: 280px;
        object-fit: cover;
        border-radius: 16px;
    }

    .booking-card {
        border: none;
        border-radius: 18px;
        overflow: hidden;
    }

    .booking-section {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 14px;
        padding: 20px;
        margin-bottom: 20px;
    }

    .form-label {
        font-weight: 600;
        color: #374151;
    }

    .form-control, .form-select {
        padding: 12px;
        border-radius: 10px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.2rem rgba(25,135,84,.12);
    }

    .price-summary {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 14px;
        padding: 20px;
    }

    .btn-booking {
        background: #15803d;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 13px;
        font-weight: 700;
    }

    .btn-booking:hover {
        background: #166534;
        color: white;
    }
</style>

<div class="booking-page">

    <!-- JUDUL -->
    <div class="mb-4">
        <span class="badge bg-success mb-2">
            PEMESANAN LAPANGAN
        </span>

        <h2 class="booking-heading">
            Booking Lapangan Futsal
        </h2>

        <p class="text-muted">
            Pilih tanggal dan waktu bermain sesuai kebutuhan Anda.
        </p>
    </div>

    <!-- PESAN ERROR -->
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Booking belum berhasil!</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <!-- DETAIL LAPANGAN -->
        <div class="col-lg-5">

            <div class="card booking-card shadow-sm">

                @if($field->gambar)
                    <img
                        src="{{ asset($field->gambar) }}"
                        class="field-image"
                        alt="{{ $field->nama }}"
                    >
                @else
                    <div class="bg-success text-white text-center p-5">
                        <h3>Lapangan Futsal</h3>
                    </div>
                @endif

                <div class="card-body p-4">

                    <span class="badge bg-success mb-2">
                        Tersedia untuk booking
                    </span>

                    <h3 class="fw-bold">
                        {{ $field->nama }}
                    </h3>

                    <p class="text-muted">
                        {{ $field->deskripsi }}
                    </p>

                    <div class="border-top pt-3">

                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">
                                Jenis Lapangan
                            </span>

                            <strong>
                                {{ $field->jenis }}
                            </strong>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span class="text-muted">
                                Harga per jam
                            </span>

                            <strong class="text-success">
                                Rp{{ number_format(
                                    $field->harga_per_jam,
                                    0,
                                    ',',
                                    '.'
                                ) }}
                            </strong>
                        </div>

                    </div>

                </div>
            </div>

            <div class="alert alert-success mt-3">
                <strong>Informasi:</strong>
                Silakan isi tanggal dan waktu bermain dengan benar.
            </div>

        </div>

        <!-- FORM BOOKING -->
        <div class="col-lg-7">

            <div class="card booking-card shadow-sm">

                <div class="card-body p-4">

                    <h4 class="fw-bold mb-1">
                        Form Pemesanan
                    </h4>

                    <p class="text-muted mb-4">
                        Lengkapi informasi pemesanan Anda.
                    </p>

                    <form
                        action="{{ route('booking.store') }}"
                        method="POST"
                        id="bookingForm">

                        @csrf

                        <input
                            type="hidden"
                            name="field_id"
                            value="{{ $field->id }}"
                        >

                        <!-- TANGGAL -->
                        <div class="booking-section">

                            <label class="form-label">
                                Tanggal Bermain
                            </label>

                            <input
                                type="date"
                                name="tanggal"
                                class="form-control"
                                value="{{ old('tanggal') }}"
                                min="{{ now()->toDateString() }}"
                                required
                            >

                            @error('tanggal')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror

                        </div>

                        <!-- JAM -->
                        <div class="booking-section">

                            <h6 class="fw-bold mb-3">
                                Waktu Bermain
                            </h6>

                            <div class="row">

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Jam Mulai
                                    </label>

                                    <input
                                        type="time"
                                        name="jam_mulai"
                                        id="jam_mulai"
                                        class="form-control"
                                        value="{{ old('jam_mulai') }}"
                                        step="1800"
                                        required
                                    >

                                </div>

                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Jam Selesai
                                    </label>

                                    <input
                                        type="time"
                                        name="jam_selesai"
                                        id="jam_selesai"
                                        class="form-control"
                                        value="{{ old('jam_selesai') }}"
                                        step="1800"
                                        required
                                    >

                                </div>

                            </div>

                            <div class="text-muted small">
                                Minimal durasi booking mengikuti
                                ketentuan pengelola lapangan.
                            </div>

                        </div>

                        <!-- RINGKASAN HARGA -->
                        <div class="price-summary mb-4">

                            <h5 class="fw-bold mb-3">
                                Ringkasan Pembayaran
                            </h5>

                            <div class="d-flex justify-content-between mb-2">

                                <span>Harga per jam</span>

                                <strong>
                                    Rp{{ number_format(
                                        $field->harga_per_jam,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                </strong>

                            </div>

                            <div class="d-flex justify-content-between mb-2">

                                <span>Durasi</span>

                                <strong id="durasi">
                                    0 jam
                                </strong>

                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">

                                <span class="fw-bold">
                                    Total Pembayaran
                                </span>

                                <h4 class="text-success fw-bold mb-0"
                                    id="totalHarga">
                                    Rp0
                                </h4>

                            </div>

                            <small class="text-muted">
                                Estimasi harga berdasarkan durasi bermain.
                                Total final dihitung kembali oleh server.
                            </small>

                        </div>

                        <!-- TOMBOL -->
                        <button
                            type="submit"
                            class="btn btn-booking w-100">

                            Konfirmasi Booking →

                        </button>

                        <a
                            href="{{ route('fields.index') }}"
                            class="btn btn-outline-secondary w-100 mt-2">

                            Kembali ke Daftar Lapangan

                        </a>

                    </form>

                </div>
            </div>

        </div>

    </div>

</div>

<!-- JAVASCRIPT PERHITUNGAN HARGA -->
<script>
    const hargaPerJam = Number(
        @json((float) $field->harga_per_jam)
    );

    const jamMulai = document.getElementById('jam_mulai');
    const jamSelesai = document.getElementById('jam_selesai');

    const durasiElement = document.getElementById('durasi');
    const totalElement = document.getElementById('totalHarga');

    function hitungHarga() {

        if (!jamMulai.value || !jamSelesai.value) {
            durasiElement.textContent = '0 jam';
            totalElement.textContent = 'Rp0';
            return;
        }

        const mulai = jamMulai.value.split(':');
        const selesai = jamSelesai.value.split(':');

        const menitMulai =
            Number(mulai[0]) * 60 + Number(mulai[1]);

        const menitSelesai =
            Number(selesai[0]) * 60 + Number(selesai[1]);

        const durasi = (menitSelesai - menitMulai) / 60;

        if (durasi <= 0) {
            durasiElement.textContent = 'Waktu tidak valid';
            totalElement.textContent = 'Rp0';
            return;
        }

        const total = durasi * hargaPerJam;

        durasiElement.textContent =
            durasi.toLocaleString('id-ID') + ' jam';

        totalElement.textContent =
            'Rp' + total.toLocaleString('id-ID');
    }

    jamMulai.addEventListener('change', hitungHarga);
    jamSelesai.addEventListener('change', hitungHarga);

    hitungHarga();
</script>

@endsection
