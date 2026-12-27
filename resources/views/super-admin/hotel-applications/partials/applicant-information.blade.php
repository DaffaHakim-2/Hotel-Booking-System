<div class="col-lg-5">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-person-circle fs-4 text-primary me-2"></i>
                <h5 class="fw-bold mb-0">Informasi Pemohon</h5>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted small">Nama Lengkap</label>
                <p class="fw-semibold mb-0">
                    {{ $application->applicant->first_name }}
                    {{ $application->applicant->last_name }}
                </p>
            </div>

            <div class="mb-3">
                <label class="text-muted small">Email</label>
                <p class="mb-0">
                    {{ $application->applicant->email }}
                </p>
            </div>

            <div class="mb-3">
                <label class="text-muted small">Nomor Telepon</label>
                <p class="mb-0">
                    {{ $application->applicant->phone ?: '-' }}
                </p>
            </div>

            <div class="mb-0">
                <label class="text-muted small">Tanggal Pengajuan</label>
                <p class="mb-0">
                    {{ $application->created_at->format('d-m-Y H:i') }}
                </p>
            </div>

        </div>
    </div>
</div>