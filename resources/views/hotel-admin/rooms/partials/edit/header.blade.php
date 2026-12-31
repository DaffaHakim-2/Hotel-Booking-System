<div class="d-flex flex-column flex-md-row
            justify-content-between align-items-md-center
            gap-3 mb-4">

    <div>
        <h4 class="mb-1">Edit Kamar Fisik</h4>

        <p class="text-muted mb-0">
            Hotel: {{ $hotel->hotel_name }}
            <span class="mx-1">|</span>
            Nomor Kamar: {{ $room->room_number }}
        </p>
    </div>

    <div>
        <a href="{{ route('hotel-admin.rooms.index', $hotel->id) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

</div>