
{{-- Header halaman tambah kamar --}}
<div class="mb-4">

    <div class="d-flex align-items-center gap-2 mb-2">
        <a href="{{ route('hotel-admin.rooms.index', $hotel->id) }}"
           class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left"></i>
        </a>

        <span class="text-muted small">
            Manajemen Kamar Fisik
        </span>
    </div>

    <h4 class="fw-bold mb-1">
        <i class="bi bi-plus-circle me-2"></i>
        Tambah Kamar Fisik
    </h4>

    <p class="text-muted mb-0">
        Tambahkan kamar fisik untuk hotel
        <strong>{{ $hotel->hotel_name }}</strong>.
    </p>

</div>
