
{{-- Notifikasi sukses --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Password sementara --}}
@if (session('temporary_password'))
    <div class="alert alert-warning border-0 shadow-sm">
        <h6 class="fw-bold">
            <i class="bi bi-key-fill me-2"></i>
            Password Sementara Hotel Admin
        </h6>

        <p class="mb-2">
            Simpan dan berikan password ini kepada pemilik hotel.
            Password hanya ditampilkan pada kesempatan ini.
        </p>

        <div class="input-group">
            <input
                type="text"
                id="temporaryPassword"
                class="form-control fw-semibold"
                value="{{ session('temporary_password') }}"
                readonly
            >

            <button
                type="button"
                class="btn btn-outline-secondary"
                onclick="copyTemporaryPassword()"
            >
                <i class="bi bi-clipboard me-1"></i>
                Salin
            </button>
        </div>
    </div>
@endif

{{-- Notifikasi error --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
