@extends('layouts.app')

@section('title', 'Pengajuan Hotel')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-column flex-md-row
                justify-content-between align-items-md-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Pengajuan Hotel</h2>
            <p class="text-muted mb-0">
                Kelola dan periksa pengajuan pendaftaran hotel dari Customer.
            </p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if ($applications->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-building fs-1 text-muted"></i>
                    <h5 class="mt-3">Belum Ada Pengajuan Hotel</h5>
                    <p class="text-muted mb-0">
                        Pengajuan hotel dari Customer akan tampil di sini.
                    </p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No.</th>
                                <th>Nama Hotel</th>
                                <th>Pengaju</th>
                                <th>Email</th>
                                <th>Tanggal Pengajuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($applications as $application)
                                <tr>
                                    <td>
                                        {{ $applications->firstItem() + $loop->index }}
                                    </td>

                                    <td class="fw-semibold">
                                        {{ $application->hotel_name }}
                                    </td>

                                    <td>
                                        {{ $application->applicant->first_name }}
                                        {{ $application->applicant->last_name }}
                                    </td>

                                    <td>
                                        {{ $application->applicant->email }}
                                    </td>

                                    <td>
                                        {{ $application->created_at->format('d-m-Y H:i') }}
                                    </td>

                                    <td>
                                        @if ($application->status === 'pending')
                                            <span class="badge bg-warning text-dark">
                                                Menunggu Persetujuan
                                            </span>
                                        @elseif ($application->status === 'revision')
                                            <span class="badge bg-info text-dark">
                                                Perlu Revisi
                                            </span>
                                        @elseif ($application->status === 'approved')
                                            <span class="badge bg-success">
                                                Disetujui
                                            </span>
                                        @elseif ($application->status === 'rejected')
                                            <span class="badge bg-danger">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ ucfirst($application->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('hotel-applications.show', $application->id) }}"
                                        class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $applications->links() }}
                </div>
            @endif

        </div>
    </div>

</div>
@endsection
