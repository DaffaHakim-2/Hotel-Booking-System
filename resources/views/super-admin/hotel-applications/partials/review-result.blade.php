@if (in_array($application->status, ['revision', 'rejected'], true))
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-clipboard-check fs-4 text-primary me-2"></i>
                    <h5 class="fw-bold mb-0">Hasil Peninjauan</h5>
                </div>

                <hr>

                @if ($application->status === 'revision')
                    <div class="alert alert-info mb-0">
                        <h6 class="fw-bold">
                            <i class="bi bi-info-circle me-1"></i>
                            Pengajuan Memerlukan Revisi
                        </h6>

                        <p class="mb-2">
                            Silakan perhatikan catatan revisi berikut:
                        </p>

                        <p class="mb-0">
                            {{ $application->revision_notes ?: '-' }}
                        </p>
                    </div>

                @elseif ($application->status === 'rejected')
                    <div class="alert alert-danger mb-0">
                        <h6 class="fw-bold">
                            <i class="bi bi-x-circle me-1"></i>
                            Pengajuan Ditolak
                        </h6>

                        <p class="mb-2">
                            Alasan penolakan:
                        </p>

                        <p class="mb-0">
                            {{ $application->rejection_reason ?: '-' }}
                        </p>
                    </div>
                @endif

                @if ($application->reviewed_at)
                    <div class="text-muted small mt-3">
                        Ditinjau pada:
                        {{ $application->reviewed_at->format('d-m-Y H:i') }}
                    </div>
                @endif

            </div>
        </div>
    </div>
@endif