
@extends('layouts.app')

@section('title', 'Sewa Lapangan Futsal')

@push('styles')
<style>
    body {
        background: #f4f7f5;
    }

    .hero {
        background: #14532d;
        color: white;
        padding: 65px 20px;
        border-radius: 15px;
    }

    .card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
    }

    .card-img-top {
        height: 220px;
        object-fit: cover;
    }

    .btn-booking {
        background: #166534;
        color: white;
        border: none;
    }

    .btn-booking:hover {
        background: #14532d;
        color: white;
    }

    @media (max-width: 767px) {
        .hero {
            padding: 35px 15px;
        }

        .hero h1 {
            font-size: 25px;
        }

        .card-img-top {
            height: 190px;
        }
    }
</style>
@endpush


@section('content')

    <!-- BANNER UTAMA -->
    <div class="hero text-center mb-5">

        <h1 class="fw-bold">
            Sewa Lapangan Futsal
        </h1>

        <p>
            Pesan lapangan futsal dengan mudah dan cepat.
        </p>

        <a href="#lapangan" class="btn btn-light">
            Lihat Lapangan
        </a>

    </div>


    <!-- DAFTAR LAPANGAN -->
    <h2 class="fw-bold mb-4" id="lapangan">
        Daftar Lapangan Futsal
    </h2>

    <div class="row">

        @forelse ($fields as $field)

            <div class="col-12 col-sm-6 col-lg-4 mb-4">

                <div class="card shadow-sm h-100">

                    <!-- FOTO LAPANGAN -->
                    @if($field->gambar)

                        <img
                            src="{{ asset($field->gambar) }}"
                            class="card-img-top"
                            alt="{{ $field->nama }}"
                        >

                    @else

                        <div class="bg-light text-center p-5">
                            Foto belum tersedia
                        </div>

                    @endif


                    <!-- INFORMASI LAPANGAN -->
                    <div class="card-body d-flex flex-column">

                        <h4 class="fw-bold">
                            {{ $field->nama }}
                        </h4>

                        <span class="badge bg-success align-self-start">
                            {{ $field->jenis }}
                        </span>

                        <p class="mt-3">
                            {{ $field->deskripsi }}
                        </p>

                        <h5 class="text-success fw-bold">
                            Rp{{ number_format(
                                $field->harga_per_jam,
                                0,
                                ',',
                                '.'
                            ) }} / jam
                        </h5>

                        <a
                            href="{{ route('booking.create', $field->id) }}"
                            class="btn btn-booking w-100 mt-auto">

                            Booking Sekarang

                        </a>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-warning">
                    Belum ada lapangan yang tersedia.
                </div>

            </div>

        @endforelse

    </div>

@endsection
