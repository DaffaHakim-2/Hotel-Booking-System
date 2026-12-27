
@if ($application->status === 'approved')
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-column flex-md-row
                            justify-content-between align-items-md-center gap-3">

                    <div>
                        <h5 class="fw-semibold mb-1">
                            <i class="bi bi-person-gear text-primary me-2"></i>
                            Akun Hotel Admin
                        </h5>

                        @if ($application->hotel)
                            <p class="text-success mb-0">
                                <i class="bi bi-check-circle-fill me-1"></i>
                                Data hotel sudah dibuat dan terhubung dengan akun Hotel Admin.
                            </p>
                        @else
                            <p class="text-muted mb-0">
                                Pengajuan telah disetujui. Buat akun Hotel Admin
                                dan data hotel untuk menyelesaikan proses pendaftaran.
                            </p>
                        @endif
                    </div>

                    @unless ($application->hotel)
                        <a
                            href="{{ route('hotel-applications.create-hotel-admin', $application->id) }}"
                            class="btn btn-primary flex-shrink-0"
                        >
                            <i class="bi bi-person-plus me-1"></i>
                            Buat Akun Hotel Admin
                        </a>
                    @endunless

                </div>
            </div>
        </div>
    </div>
@endif
