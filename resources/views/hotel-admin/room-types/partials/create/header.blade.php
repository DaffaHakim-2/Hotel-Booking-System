{{-- Header halaman --}}
<div class="mb-4">

    <div class="mb-3">
        <a href="{{ route('hotel-admin.room-types.index', $hotel->id) }}"
            class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Manajemen Tipe Kamar
        </a>
    </div>

    <div>
        <h4 class="fw-bold mb-1">Tambah Tipe Kamar</h4>

        <p class="text-muted mb-0">
            Tambahkan tipe kamar baru untuk hotel
            <strong>{{ $hotel->hotel_name }}</strong>.
        </p>
    </div>

</div>