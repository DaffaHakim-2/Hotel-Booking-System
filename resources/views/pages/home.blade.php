@extends('layouts.app')

@section('title', 'Home - Hotel Booking System')

@section('content')

    {{-- Hero Section --}}
    <section class="bg-light py-5">
        <div class="container py-lg-5">

            <div class="row align-items-center g-5">

                <div class="col-lg-6">

                    <span class="badge bg-primary-subtle text-primary mb-3">
                        Hotel Booking Made Easy
                    </span>

                    <h1 class="display-4 fw-bold mb-4">
                        Temukan Hotel Terbaik untuk Perjalananmu
                    </h1>

                    <p class="lead text-secondary mb-4">
                        Cari, bandingkan, dan pesan kamar hotel
                        dengan mudah melalui satu platform.
                    </p>

                    <a href="#hotel-search" class="btn btn-primary btn-lg">
                        <i class="bi bi-search me-2"></i>
                        Cari Hotel
                    </a>

                </div>

                <div class="col-lg-6">

                    <div class="rounded-4 bg-primary-subtle p-5 text-center">
                        <i class="bi bi-buildings display-1 text-primary"></i>

                        <h4 class="mt-3 fw-bold">
                            Your Next Stay Starts Here
                        </h4>

                        <p class="text-secondary mb-0">
                            Temukan pengalaman menginap yang nyaman.
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </section>

    {{-- Search Section --}}
    <section class="container py-5" id="hotel-search">

        <div class="text-center mb-4">
            <h2 class="fw-bold">Cari Penginapan</h2>
            <p class="text-secondary">
                Masukkan informasi perjalananmu.
            </p>
        </div>

        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4">

                <form>

                    <div class="row g-3">

                        <div class="col-lg-3">
                            <label for="location" class="form-label fw-semibold">
                                Lokasi
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="location"
                                placeholder="Kota atau nama hotel"
                                autofocus
                            >
                        </div>

                        <div class="col-lg-2">
                            <label for="check_in" class="form-label fw-semibold">
                                Check-in
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="check_in"
                            >
                        </div>

                        <div class="col-lg-2">
                            <label for="check_out" class="form-label fw-semibold">
                                Check-out
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="check_out"
                            >
                        </div>

                        <div class="col-lg-3">
                            <label for="guests" class="form-label fw-semibold">
                                Tamu dan Kamar
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="guests"
                                placeholder="2 Tamu, 1 Kamar"
                            >
                        </div>

                        <div class="col-lg-2 d-flex align-items-end">
                            <button
                                type="button"
                                class="btn btn-primary w-100"
                            >
                                <i class="bi bi-search me-1"></i>
                                Cari
                            </button>
                        </div>

                    </div>

                </form>

            </div>
        </div>

    </section>

    {{-- Popular Hotels --}}
    <section class="container py-5" id="hotels">

        <div class="text-center mb-4">
            <h2 class="fw-bold">Hotel Pilihan</h2>
            <p class="text-secondary">
                Temukan penginapan untuk perjalanan berikutnya.
            </p>
        </div>

        <div class="row g-4">

            @for ($i = 1; $i <= 3; $i++)

                <div class="col-md-6 col-lg-4">

                    <div class="card h-100 border-0 shadow-sm">

                        <div class="bg-light text-center py-5">
                            <i class="bi bi-building display-3 text-secondary"></i>
                        </div>

                        <div class="card-body">

                            <h5 class="fw-bold">
                                Hotel Contoh {{ $i }}
                            </h5>

                            <p class="text-secondary mb-2">
                                <i class="bi bi-geo-alt me-1"></i>
                                Lokasi hotel
                            </p>

                            <div class="mb-3">
                                <span class="text-warning">
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star-fill"></i>
                                    <i class="bi bi-star"></i>
                                </span>

                                <small class="text-secondary ms-1">
                                    Contoh rating
                                </small>
                            </div>

                            <p class="text-secondary small">
                                Informasi hotel akan ditampilkan
                                setelah data hotel tersedia.
                            </p>

                            <a href="#" class="btn btn-outline-primary w-100">
                                Lihat Detail
                            </a>

                        </div>

                    </div>

                </div>

            @endfor

        </div>

    </section>

    {{-- Benefits --}}
    <section class="bg-light py-5" id="benefits">

        <div class="container py-4">

            <div class="text-center mb-5">
                <h2 class="fw-bold">Mengapa Memilih Kami?</h2>
                <p class="text-secondary">
                    Kemudahan dan kenyamanan dalam pemesanan hotel.
                </p>
            </div>

            <div class="row g-4">

                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <i class="bi bi-shield-check display-4 text-primary"></i>
                        <h5 class="fw-bold mt-3">Pembayaran Aman</h5>
                        <p class="text-secondary">
                            Mendukung proses pembayaran melalui payment gateway.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <i class="bi bi-headset display-4 text-primary"></i>
                        <h5 class="fw-bold mt-3">Dukungan Pelanggan</h5>
                        <p class="text-secondary">
                            Informasi bantuan untuk kebutuhan pemesanan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <i class="bi bi-tags display-4 text-primary"></i>
                        <h5 class="fw-bold mt-3">Pilihan Hotel</h5>
                        <p class="text-secondary">
                            Beragam pilihan hotel dalam satu platform.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="text-center">
                        <i class="bi bi-calendar-check display-4 text-primary"></i>
                        <h5 class="fw-bold mt-3">Booking Mudah</h5>
                        <p class="text-secondary">
                            Proses pencarian dan pemesanan yang praktis.
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </section>

@endsection
