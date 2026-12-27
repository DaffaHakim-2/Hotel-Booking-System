@extends('layouts.app')

@section('title', 'Pengajuan Hotel Saya')

@section('content')
<div class="container py-5">

    {{-- Header halaman --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Pengajuan Hotel Saya</h2>
            <p class="text-secondary mb-0">
                Kelola dan pantau status pengajuan pendaftaran hotel kamu.
            </p>
        </div>

        <a href="{{ route('customer.hotel-applications.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-2"></i>
            Ajukan Hotel
        </a>
    </div>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}

            <button type="button" class="btn-close"
                    data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- Daftar pengajuan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No.</th>
                            <th>Nama Hotel</th>
                            <th>Lokasi</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($applications as $application)
                            <tr>
                                <td class="ps-4">
                                    {{ $applications->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $application->hotel_name }}
                                    </span>
                                </td>

                                <td>
                                    {{ $application->city }},
                                    {{ $application->province }}
                                </td>

                                <td>
                                    {{ $application->created_at->format('d-m-Y') }}
                                </td>

                                {{-- Status pengajuan --}}
                                <td>
                                    @switch($application->status)
                                        @case('pending')
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Pemeriksaan
                                            </span>
                                            @break

                                        @case('revision')
                                            <span class="badge bg-info text-dark">
                                                Perlu Revisi
                                            </span>
                                            @break

                                        @case('approved')
                                            <span class="badge bg-success">
                                                Disetujui
                                            </span>
                                            @break

                                        @case('rejected')
                                            <span class="badge bg-danger">
                                                Ditolak
                                            </span>
                                            @break

                                        @default
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($application->status) }}
                                            </span>
                                    @endswitch
                                </td>

                                {{-- Catatan revisi atau penolakan --}}
                                <td style="min-width: 250px;">
                                    @if ($application->status === 'revision')
                                        <div class="text-info">
                                            <i class="bi bi-info-circle me-1"></i>
                                            {{ $application->revision_notes ?: 'Belum ada catatan revisi.' }}
                                        </div>

                                    @elseif ($application->status === 'rejected')
                                        <span class="text-danger">
                                            {{ $application->rejection_reason ?: '-' }}
                                        </span>

                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                {{-- Aksi --}}
                                <td class="text-center pe-4" style="min-width: 170px;">
                                    @if ($application->status === 'revision')
                                        <a href="{{ route('customer.hotel-applications.edit', $application->id) }}"
                                           class="btn btn-sm btn-warning text-dark text-nowrap">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Perbaiki Pengajuan
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 px-3">
                                    <div class="mb-3">
                                        <i class="bi bi-building fs-1 text-secondary"></i>
                                    </div>

                                    <h5 class="fw-semibold">
                                        Belum Ada Pengajuan Hotel
                                    </h5>

                                    <p class="text-secondary mb-4">
                                        Kamu belum pernah mengajukan pendaftaran hotel.
                                        Mulai pengajuan pertamamu sekarang.
                                    </p>

                                    <a href="{{ route('customer.hotel-applications.create') }}"
                                       class="btn btn-primary">
                                        <i class="bi bi-plus-lg me-2"></i>
                                        Ajukan Hotel Sekarang
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        {{-- Pagination --}}
        @if ($applications->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $applications->links() }}
            </div>
        @endif
    </div>

</div>
@endsection