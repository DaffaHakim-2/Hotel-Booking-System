@extends('layouts.app')

@section('title', 'Customer Dashboard')

@section('content')
<div class="container py-5">

    {{-- Dashboard Header --}}
    <div class="mb-4">
        <h2 class="fw-bold">Customer Dashboard</h2>
        <p class="text-secondary mb-0">
            Selamat datang, {{ auth()->user()->first_name }}!
            Temukan hotel dan kelola pemesananmu di sini.
        </p>
    </div>

    {{-- Welcome Information --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center">
                <div class="me-3 text-primary fs-1">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div>
                    <h5 class="fw-bold mb-1">
                        Selamat datang di Hotel Booking System
                    </h5>
                    <p class="text-secondary mb-0">
                        Nikmati kemudahan mencari dan memesan hotel
                        sesuai kebutuhan perjalananmu.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Main Menu --}}
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <i class="bi bi-search text-primary fs-2"></i>
                    <h5 class="fw-bold mt-3">Cari Hotel</h5>
                    <p class="text-secondary">
                        Temukan hotel berdasarkan lokasi dan kebutuhanmu.
                    </p>
                    <a href="/" class="btn btn-outline-primary">
                        Cari Sekarang
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <i class="bi bi-calendar-check text-primary fs-2"></i>
                    <h5 class="fw-bold mt-3">Pemesanan Saya</h5>
                    <p class="text-secondary">
                        Lihat dan kelola riwayat pemesanan hotelmu.
                    </p>
                    <button type="button" class="btn btn-outline-secondary" disabled>
                        Segera Hadir
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <i class="bi bi-person-gear text-primary fs-2"></i>
                    <h5 class="fw-bold mt-3">Profil Saya</h5>
                    <p class="text-secondary">
                        Informasi akun dan data pribadi pengguna.
                    </p>
                    <button type="button" class="btn btn-outline-secondary" disabled>
                        Segera Hadir
                    </button>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
