@extends('layouts.app')

@section('title', 'Dashboard Hotel Admin')

@section('content')
<div class="container py-4">

    {{-- Header Dashboard --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard Hotel Admin</h3>

        <p class="text-secondary mb-0">
            Selamat datang, {{ auth()->user()->first_name }}.
            Kelola hotel dan aktivitas operasional Anda melalui dashboard ini.
        </p>
    </div>

    {{-- Statistik --}}
    <div class="row g-4 mb-4">

        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-secondary mb-2">Total Hotel Aktif</p>
                            <h2 class="fw-bold mb-0">
                                {{ $totalHotels }}
                            </h2>
                        </div>

                        <div class="bg-primary-subtle text-primary rounded-3 p-3">
                            <i class="bi bi-building fs-3"></i>
                        </div>
                    </div>

                    <a href="{{ route('hotel-admin.hotels.index') }}"
                        class="btn btn-sm btn-outline-primary mt-3">
                        Lihat Hotel Saya
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- Menu Pengelolaan --}}
    <div class="mb-3">
        <h5 class="fw-bold mb-1">Menu Pengelolaan</h5>
        <p class="text-secondary mb-0">
            Akses fitur untuk mengelola operasional hotel Anda.
        </p>
    </div>

    <div class="row g-4">

        {{-- Manajemen Hotel --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="bg-primary-subtle text-primary rounded-3 p-3 d-inline-block">
                        <i class="bi bi-building fs-3"></i>
                    </div>

                    <h5 class="fw-bold mt-3">Manajemen Hotel</h5>

                    <p class="text-secondary">
                        Kelola informasi, profil, alamat, dan foto hotel yang ditugaskan kepada Anda.
                    </p>

                    <a href="{{ route('hotel-admin.hotels.index') }}"
                        class="btn btn-outline-primary btn-sm">
                        Buka Manajemen Hotel
                    </a>
                </div>
            </div>
        </div>

        {{-- Manajemen Kamar --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="bg-success-subtle text-success rounded-3 p-3 d-inline-block">
                        <i class="bi bi-door-open fs-3"></i>
                    </div>

                    <h5 class="fw-bold mt-3">Manajemen Kamar</h5>

                    <p class="text-secondary">
                        Kelola tipe kamar, nomor kamar, fasilitas, dan ketersediaan kamar.
                    </p>

                    <span class="badge bg-secondary-subtle text-secondary">
                        Segera tersedia
                    </span>
                </div>
            </div>
        </div>

        {{-- Manajemen Booking --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="bg-warning-subtle text-warning-emphasis rounded-3 p-3 d-inline-block">
                        <i class="bi bi-calendar-check fs-3"></i>
                    </div>

                    <h5 class="fw-bold mt-3">Manajemen Booking</h5>

                    <p class="text-secondary">
                        Periksa pemesanan pelanggan dan kelola persetujuan booking.
                    </p>

                    <span class="badge bg-secondary-subtle text-secondary">
                        Segera tersedia
                    </span>
                </div>
            </div>
        </div>

        {{-- Pemeliharaan Kamar --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="bg-danger-subtle text-danger rounded-3 p-3 d-inline-block">
                        <i class="bi bi-tools fs-3"></i>
                    </div>

                    <h5 class="fw-bold mt-3">Pemeliharaan Kamar</h5>

                    <p class="text-secondary">
                        Kelola kamar yang sedang diperbaiki atau tidak tersedia untuk dipesan.
                    </p>

                    <span class="badge bg-secondary-subtle text-secondary">
                        Segera tersedia
                    </span>
                </div>
            </div>
        </div>

        {{-- Laporan --}}
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="bg-info-subtle text-info rounded-3 p-3 d-inline-block">
                        <i class="bi bi-bar-chart-line fs-3"></i>
                    </div>

                    <h5 class="fw-bold mt-3">Laporan dan Statistik</h5>

                    <p class="text-secondary">
                        Pantau performa hotel, jumlah pemesanan, dan pendapatan.
                    </p>

                    <span class="badge bg-secondary-subtle text-secondary">
                        Segera tersedia
                    </span>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
