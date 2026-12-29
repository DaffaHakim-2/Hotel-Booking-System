
{{-- Header halaman Edit Hotel --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Edit Informasi Hotel</h3>
        <p class="text-muted mb-0">
            Perbarui informasi hotel yang Anda kelola.
        </p>
    </div>

    <a href="{{ route('hotel-admin.hotels.show', $hotel->id) }}"
        class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>
</div>
