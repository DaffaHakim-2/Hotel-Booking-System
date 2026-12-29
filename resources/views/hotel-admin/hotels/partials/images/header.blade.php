
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Manajemen Foto Hotel</h3>
        <p class="text-muted mb-0">
            Kelola foto untuk {{ $hotel->hotel_name }}.
        </p>
    </div>

    <a href="{{ route('hotel-admin.hotels.show', $hotel->id) }}"
        class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali ke Detail Hotel
    </a>
</div>
