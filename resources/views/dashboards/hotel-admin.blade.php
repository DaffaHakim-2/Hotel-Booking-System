@extends('layouts.app')

@section('title', 'Hotel Admin Dashboard')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">Hotel Admin Dashboard</h2>

        <p class="text-secondary">
            Selamat datang, {{ auth()->user()->first_name }}.
        </p>
    </div>

    <div class="alert alert-primary">
        <i class="bi bi-info-circle me-2"></i>
        Kamu login sebagai Hotel Admin.
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <i class="bi bi-building fs-2 text-primary"></i>
                    <h5 class="fw-bold mt-3">Manajemen Hotel</h5>
                    <p class="text-secondary mb-0">
                        Kelola informasi dan profil hotel yang ditugaskan kepadamu.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <i class="bi bi-door-open fs-2 text-primary"></i>
                    <h5 class="fw-bold mt-3">Manajemen Kamar</h5>
                    <p class="text-secondary mb-0">
                        Kelola tipe kamar, nomor kamar, dan fasilitas hotel.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <i class="bi bi-calendar-check fs-2 text-primary"></i>
                    <h5 class="fw-bold mt-3">Manajemen Booking</h5>
                    <p class="text-secondary mb-0">
                        Periksa dan kelola permintaan pemesanan pelanggan.
                    </p>
                </div>
            </div>
        </div>

    </div>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf

        <button type="submit" class="btn btn-outline-danger">
            <i class="bi bi-box-arrow-right me-2"></i>
            Logout
        </button>
    </form>

</div>
@endsection
