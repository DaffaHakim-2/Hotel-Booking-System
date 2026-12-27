@extends('layouts.app')

@section('title', 'Manajemen Hotel')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Manajemen Hotel</h2>
            <p class="text-secondary mb-0">
                Kelola seluruh hotel yang terdaftar di Hotel Booking System.
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            <button type="button" class="btn btn-primary" disabled>
                <i class="bi bi-plus-lg me-1"></i>
                Tambah Hotel
            </button>
        </div>
    </div>

    {{-- Informasi --}}
    <div class="alert alert-info border-0">
        <i class="bi bi-info-circle me-2"></i>
        Fitur tambah hotel akan diaktifkan setelah alur persetujuan
        permohonan hotel dan pembuatan akun Hotel Admin selesai.
    </div>

    {{-- Daftar Hotel --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <div class="p-4 border-bottom">
                <h5 class="fw-bold mb-0">Daftar Hotel</h5>
            </div>

            @if ($hotels->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-building text-secondary" style="font-size: 3rem;"></i>

                    <h5 class="fw-bold mt-3">Belum Ada Hotel</h5>

                    <p class="text-secondary mb-0">
                        Belum ada data hotel yang terdaftar di sistem.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">No.</th>
                                <th>Nama Hotel</th>
                                <th>Lokasi</th>
                                <th>Hotel Admin</th>
                                <th>Bintang</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($hotels as $hotel)
                                <tr>
                                    <td class="px-4">
                                        {{ $hotels->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <span class="fw-semibold">
                                            {{ $hotel->hotel_name }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $hotel->city }}, {{ $hotel->province }}
                                    </td>

                                    <td>
                                        {{ $hotel->hotelAdmin->first_name ?? '-' }}
                                        {{ $hotel->hotelAdmin->last_name ?? '' }}
                                    </td>

                                    <td>
                                        @if ($hotel->star_rating)
                                            <i class="bi bi-star-fill text-warning"></i>
                                            {{ $hotel->star_rating }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @if ($hotel->archived)
                                            <span class="badge bg-secondary">Diarsipkan</span>
                                        @else
                                            <span class="badge bg-success">Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-4">
                    {{ $hotels->links() }}
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
