@extends('layouts.app')

@section('title', 'Detail Hotel')

@section('content')
<div class="container py-4">

{{-- Notifikasi --}}
@include('hotel-admin.hotels.partials.alerts')


    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Hotel</h3>
            <p class="text-secondary mb-0">
                Informasi lengkap hotel yang Anda kelola.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">

            {{-- Kelola foto hotel --}}
            <a href="{{ route('hotel-admin.hotels.images.index', $hotel->id) }}"
                class="btn btn-primary">
                <i class="bi bi-images me-1"></i>
                Kelola Foto
            </a>

            {{-- Kembali ke daftar hotel --}}
            <a href="{{ route('hotel-admin.hotels.index') }}"
                class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Kembali
            </a>

        </div>
    </div>


    {{-- Informasi Umum --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Informasi Umum</h5>

            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-secondary">Nama Hotel</small>
                    <p class="fw-semibold mb-0">{{ $hotel->hotel_name }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Slug</small>
                    <p class="fw-semibold mb-0">{{ $hotel->slug }}</p>
                </div>

                <div class="col-12">
                    <small class="text-secondary">Deskripsi</small>
                    <p class="mb-0">
                        {{ $hotel->description ?: 'Belum ada deskripsi hotel.' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Kategori Bintang</small>
                    <p class="fw-semibold mb-0">
                        {{ $hotel->star_rating ? $hotel->star_rating . ' Bintang' : 'Belum ditentukan' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Alamat --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Informasi Alamat</h5>

            <div class="row g-4">
                <div class="col-12">
                    <small class="text-secondary">Alamat Lengkap</small>
                    <p class="fw-semibold mb-0">{{ $hotel->address }}</p>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary">Kota</small>
                    <p class="fw-semibold mb-0">{{ $hotel->city }}</p>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary">Provinsi</small>
                    <p class="fw-semibold mb-0">{{ $hotel->province }}</p>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary">Kode Pos</small>
                    <p class="fw-semibold mb-0">{{ $hotel->postal_code ?: '-' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Negara</small>
                    <p class="fw-semibold mb-0">{{ $hotel->country }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Koordinat</small>
                    <p class="fw-semibold mb-0">
                        {{ $hotel->latitude ?? '-' }},
                        {{ $hotel->longitude ?? '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Kontak --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Informasi Kontak</h5>

            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-secondary">Nomor Telepon</small>
                    <p class="fw-semibold mb-0">{{ $hotel->phone ?: '-' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Email Hotel</small>
                    <p class="fw-semibold mb-0">{{ $hotel->email ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Informasi Waktu --}}
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Informasi Check-in dan Check-out</h5>

            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-secondary">Waktu Check-in</small>
                    <p class="fw-semibold mb-0">
                        {{ $hotel->check_in_time ? \Carbon\Carbon::parse($hotel->check_in_time)->format('H:i') : '-' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Waktu Check-out</small>
                    <p class="fw-semibold mb-0">
                        {{ $hotel->check_out_time ? \Carbon\Carbon::parse($hotel->check_out_time)->format('H:i') : '-' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
