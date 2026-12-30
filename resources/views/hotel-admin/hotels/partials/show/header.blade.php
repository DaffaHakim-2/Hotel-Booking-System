
{{-- Header halaman --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
        <h3 class="fw-bold mb-1">Detail Hotel</h3>
        <p class="text-secondary mb-0">
            Informasi lengkap hotel yang Anda kelola.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">

        {{-- Manajemen tipe kamar --}}
        <a href="{{ route('hotel-admin.room-types.index', $hotel->id) }}"
            class="btn btn-primary">
            <i class="bi bi-door-open me-1"></i>
            Manajemen Tipe Kamar
        </a>
        {{-- Manajemen kamar fisik --}}
        <a href="{{ route('hotel-admin.rooms.index', $hotel->id) }}"
            class="btn btn-outline-primary">
            <i class="bi bi-door-closed me-1"></i>
            Manajemen Kamar Fisik
        </a>

        {{-- Edit informasi hotel --}}
        <a href="{{ route('hotel-admin.hotels.edit', $hotel->id) }}"
            class="btn btn-outline-primary">
            <i class="bi bi-pencil-square me-1"></i>
            Edit Hotel
        </a>

        {{-- Kelola foto hotel --}}
        <a href="{{ route('hotel-admin.hotels.images.index', $hotel->id) }}"
            class="btn btn-outline-primary">
            <i class="bi bi-images me-1"></i>
            Kelola Foto
        </a>

        {{-- Kembali ke daftar hotel --}}
        <a href="{{ route('hotel-admin.hotels.index') }}"
            class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>
</div>
