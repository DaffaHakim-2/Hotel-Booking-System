<div class="d-flex justify-content-end gap-2 mt-4">

    {{-- Tombol kembali --}}
    <a href="{{ route('hotel-admin.rooms.index', $hotel->id) }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-x-circle me-1"></i>
        Batal
    </a>

    {{-- Tombol simpan perubahan --}}
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-save me-1"></i>
        Simpan Perubahan
    </button>

</div>