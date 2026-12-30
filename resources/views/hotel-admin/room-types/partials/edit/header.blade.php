
{{-- Header halaman --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

    <div>
        <h3 class="fw-bold mb-1">Edit Tipe Kamar</h3>

        <p class="text-secondary mb-0">
            Perbarui informasi tipe kamar {{ $roomType->room_type_name }}
            pada hotel {{ $hotel->hotel_name }}.
        </p>
    </div>

    <a href="{{ route('hotel-admin.room-types.index', $hotel->id) }}"
        class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>

</div>
