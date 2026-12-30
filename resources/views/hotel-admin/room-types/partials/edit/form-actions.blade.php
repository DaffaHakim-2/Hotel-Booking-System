{{-- Tombol aksi form --}}
<div class="d-flex justify-content-end gap-2">

    {{-- Batal --}}
    <a href="{{ route('hotel-admin.room-types.index', $hotel->id) }}"
        class="btn btn-outline-secondary">
        <i class="bi bi-x-circle me-1"></i>
        Batal
    </a>

    {{-- Simpan perubahan --}}
    <button type="button"
        class="btn btn-primary"
        onclick="confirmRoomTypeUpdate()">
        <i class="bi bi-save me-1"></i>
        Simpan Perubahan
    </button>

</div>