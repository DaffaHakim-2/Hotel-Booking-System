
{{-- Header halaman --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Detail Hotel</h3>
        <p class="text-secondary mb-0">
            Informasi lengkap hotel yang Anda kelola.
        </p>
    </div>

    <div class="d-flex flex-wrap gap-2">

        {{-- Kelola foto hotel --}}
        <a href="{{ route('hotel-admin.hotels.images.index', $hotel->id) }}"
            class="btn btn-primary">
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
