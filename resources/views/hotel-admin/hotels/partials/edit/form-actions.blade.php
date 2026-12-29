<div class="d-flex justify-content-end gap-2 mt-4">

    <a href="{{ route('hotel-admin.hotels.show', $hotel->id) }}"
        class="btn btn-outline-secondary">
        <i class="bi bi-x-circle me-1"></i>
        Batal
    </a>

    <button type="button"
        class="btn btn-primary"
        id="btn-simpan-perubahan"
        onclick="confirmHotelUpdate()">
        <i class="bi bi-save me-1"></i>
        Simpan Perubahan
    </button>

</div>