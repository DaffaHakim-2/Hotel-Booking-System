{{-- Tombol aksi form --}}
<div class="d-flex justify-content-end gap-2 mb-4">

    <a href="{{ route('hotel-admin.room-types.index', $hotel->id) }}"
        class="btn btn-light border">
        <i class="bi bi-x-lg me-1"></i>
        Batal
    </a>

    <button type="button"
        class="btn btn-primary"
        onclick="confirmRoomTypeStore()">
        <i class="bi bi-save me-1"></i>
        Simpan Tipe Kamar
    </button>

</div>