@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<h2 class="fw-bold mb-4">Dashboard Admin</h2>

<div class="row g-3">

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Total Lapangan</h6>
                <h2 class="text-success">
                    {{ $totalField }}
                </h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Total Booking</h6>
                <h2 class="text-primary">
                    {{ $totalBooking }}
                </h2>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h6>Total Pelanggan</h6>
                <h2 class="text-warning">
                    {{ $totalUser }}
                </h2>
            </div>
        </div>
    </div>

</div>

@endsection