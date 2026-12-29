
@extends('layouts.app')

@section('title', 'Hotel Saya')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Hotel Saya</h4>
        <p class="text-muted mb-0">
            Kelola informasi hotel yang berada di bawah pengelolaan Anda.
        </p>
    </div>

    {{-- Daftar hotel --}}
    @forelse ($hotels as $hotel)
        <div class="card border-0 shadow-sm mb-3">
            <div class="row g-0">

                {{-- Foto utama hotel --}}
                <div class="col-md-4">
                    @php
                        $primaryImage = $hotel->images
                            ->where('is_primary', true)
                            ->whereNull('archived')
                            ->first();
                    @endphp

                    @if ($primaryImage)
                        <img
                            src="{{ asset('storage/' . $primaryImage->image_path) }}"
                            class="img-fluid w-100 h-100 rounded-start"
                            style="min-height: 200px; object-fit: cover;"
                            alt="{{ $hotel->hotel_name }}"
                        >
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center rounded-start"
                            style="min-height: 200px;">
                            <div class="text-center text-muted">
                                <i class="bi bi-image fs-1"></i>
                                <p class="small mb-0">Belum ada foto hotel</p>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Informasi hotel --}}
                <div class="col-md-8">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-2">
                            {{ $hotel->hotel_name }}
                        </h5>

                        <p class="text-muted mb-2">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ $hotel->city }}, {{ $hotel->province }}
                        </p>

                        <p class="text-muted mb-3">
                            {{ $hotel->address }}
                        </p>

                        {{-- Status dan kategori bintang --}}
                        <div class="d-flex flex-wrap gap-2 mb-3">

                            @if ($hotel->star_rating)
                                <span class="badge bg-warning-subtle text-warning-emphasis">
                                    <i class="bi bi-star-fill me-1"></i>
                                    {{ $hotel->star_rating }} Bintang
                                </span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">
                                    Belum Terverifikasi
                                </span>
                            @endif

                            <span class="badge bg-success-subtle text-success">
                                Aktif
                            </span>

                        </div>

                        <hr>

                        {{-- Action --}}
                        <div class="d-flex flex-wrap gap-2">

                            {{-- Tombol Detail --}}
                            <a href="{{ route('hotel-admin.hotels.show', $hotel->id) }}"
                                class="btn btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>
                                Detail
                            </a>

                            {{-- Tombol Edit --}}
                            <a href="{{ route('hotel-admin.hotels.edit', $hotel->id) }}"
                                class="btn btn-primary">
                                <i class="bi bi-pencil-square me-1"></i>
                                Edit Hotel
                            </a>

                        </div>

                    </div>
                </div>

            </div>
        </div>

    @empty
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-building fs-1 text-muted"></i>

                <h5 class="fw-bold mt-3">Belum Ada Hotel</h5>

                <p class="text-muted mb-0">
                    Saat ini belum ada hotel yang terhubung dengan akun Anda.
                </p>
            </div>
        </div>
    @endforelse

    {{-- Pagination --}}
    @if ($hotels->hasPages())
        <div class="mt-4">
            {{ $hotels->links() }}
        </div>
    @endif

</div>
@endsection
