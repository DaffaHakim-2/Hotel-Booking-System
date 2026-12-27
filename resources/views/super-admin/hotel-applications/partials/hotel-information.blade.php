<div class="col-lg-7">
    <div class="card border-0 shadow-sm h-100">
        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-building fs-4 text-primary me-2"></i>
                <h5 class="fw-bold mb-0">Informasi Hotel</h5>
            </div>

            <hr>

            <div class="mb-3">
                <label class="text-muted small">Nama Hotel</label>
                <p class="fw-semibold mb-0">
                    {{ $application->hotel_name }}
                </p>
            </div>

            <div class="mb-3">
                <label class="text-muted small">Deskripsi</label>
                <p class="mb-0">
                    {{ $application->description ?: '-' }}
                </p>
            </div>

            <div class="mb-3">
                <label class="text-muted small">Alamat</label>
                <p class="mb-0">
                    {{ $application->address }}
                </p>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Kota</label>
                    <p class="mb-0">{{ $application->city }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Provinsi</label>
                    <p class="mb-0">{{ $application->province }}</p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Kode Pos</label>
                    <p class="mb-0">
                        {{ $application->postal_code ?: '-' }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Negara</label>
                    <p class="mb-0">{{ $application->country }}</p>
                </div>
            </div>

            <hr>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Telepon Hotel</label>
                    <p class="mb-0">
                        {{ $application->phone ?: '-' }}
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="text-muted small">Email Hotel</label>
                    <p class="mb-0">
                        {{ $application->email ?: '-' }}
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>