
{{-- Tombol aksi formulir tambah kamar --}}
<div class="d-flex flex-column flex-sm-row justify-content-end gap-2 mt-4 pt-3 border-top">

    {{-- Tombol kembali --}}
    <a href="{{ route('hotel-admin.rooms.index', $hotel->id) }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Kembali
    </a>

    {{-- Tombol simpan --}}
    <button type="submit"
            class="btn btn-primary"
            {{ $roomTypes->isEmpty() ? 'disabled' : '' }}>
        <i class="bi bi-save me-1"></i>
        Simpan Kamar
    </button>

</div>
