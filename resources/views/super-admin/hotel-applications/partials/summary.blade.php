<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <div class="d-flex flex-column flex-md-row
                    justify-content-between align-items-md-center">

            <div>
                <h5 class="fw-bold mb-2">
                    {{ $application->hotel_name }}
                </h5>

                <p class="text-muted mb-0">
                    <i class="bi bi-calendar3 me-1"></i>
                    Diajukan pada
                    {{ $application->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

            <div class="mt-3 mt-md-0">
                @if ($application->status === 'pending')
                    <span class="badge bg-warning text-dark px-3 py-2">
                        Menunggu Persetujuan
                    </span>
                @elseif ($application->status === 'revision')
                    <span class="badge bg-info text-dark px-3 py-2">
                        Perlu Revisi
                    </span>
                @elseif ($application->status === 'approved')
                    <span class="badge bg-success px-3 py-2">
                        Disetujui
                    </span>
                @elseif ($application->status === 'rejected')
                    <span class="badge bg-danger px-3 py-2">
                        Ditolak
                    </span>
                @else
                    <span class="badge bg-secondary px-3 py-2">
                        {{ ucfirst($application->status) }}
                    </span>
                @endif
            </div>

        </div>

    </div>
</div>