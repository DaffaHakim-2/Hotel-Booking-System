
{{-- Header halaman manajemen kamar fisik --}}
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">

    <div>
        <h4 class="fw-bold mb-1">
            <i class="bi bi-door-closed me-2"></i>
            Manajemen Kamar Fisik
        </h4>

        <p class="text-muted mb-0">
            Kelola kamar fisik yang tersedia di
            <strong>{{ $hotel->hotel_name }}</strong>.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">

        {{-- Tombol tambah kamar --}}
        <a href="{{ route('hotel-admin.rooms.create', $hotel->id) }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Kamar
        </a>

        {{-- Kembali ke detail hotel --}}
        <a href="{{ route('hotel-admin.hotels.show', $hotel->id) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>

    </div>

</div>
