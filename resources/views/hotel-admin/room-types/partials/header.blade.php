
{{-- Header halaman --}}
<div class="mb-4">

    <div class="mb-3">
        <a href="{{ route('hotel-admin.hotels.show', $hotel->id) }}"
            class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Detail Hotel
        </a>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Tipe Kamar</h4>

            <p class="text-muted mb-0">
                Kelola tipe kamar untuk hotel
                <strong>{{ $hotel->hotel_name }}</strong>.
            </p>
        </div>

        <a href="{{ route('hotel-admin.room-types.create', $hotel->id) }}"
            class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Tambah Tipe Kamar
        </a>
    </div>

</div>
