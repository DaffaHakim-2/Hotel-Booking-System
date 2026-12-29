
<div class="border rounded p-3 mb-3">
    <div class="row g-3 align-items-center">

        {{-- Preview foto --}}
        <div class="col-md-3">
            <img
                id="image-preview-{{ $image->id }}"
                src="{{ asset('storage/' . $image->image_path) }}"
                alt="{{ $image->image_caption ?? 'Foto hotel' }}"
                class="img-fluid rounded w-100"
                style="height: 180px; object-fit: cover;">
        </div>

        {{-- Informasi dan aksi foto --}}
        <div class="col-md-9">

            {{-- Status foto --}}
            <div class="mb-3">
                @if ($image->is_primary)
                    <span class="badge bg-success">
                        <i class="bi bi-star-fill me-1"></i>
                        Foto Utama
                    </span>
                @else
                    <span class="badge bg-secondary">Foto Galeri</span>
                @endif
            </div>

            {{-- Form edit foto --}}
            <form
                action="{{ route('hotel-admin.hotels.images.update', [$hotel->id, $image->id]) }}"
                method="POST"
                enctype="multipart/form-data"
                class="mb-3"
                onsubmit="return confirmSaveHotelImage(event);">

                @csrf
                @method('PUT')

                {{-- Pilih file foto baru --}}
                <div class="mb-3">
                    <label for="image-{{ $image->id }}" class="form-label">
                        Ganti File Foto
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="image-{{ $image->id }}"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                        onchange="previewHotelImage(this, {{ $image->id }})">

                    <div class="form-text">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                        Kosongkan jika tidak ingin mengganti foto.
                    </div>
                </div>

                {{-- Keterangan foto --}}
                <div class="mb-3">
                    <label for="caption-{{ $image->id }}" class="form-label">
                        Keterangan Foto
                    </label>

                    <input
                        type="text"
                        name="image_caption"
                        id="caption-{{ $image->id }}"
                        class="form-control"
                        value="{{ $image->image_caption }}"
                        placeholder="Masukkan keterangan foto"
                        maxlength="255">
                </div>

                <button type="submit" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-save me-1"></i>
                    Simpan Perubahan
                </button>
            </form>

            {{-- Tombol aksi foto --}}
            <div class="d-flex flex-wrap gap-2">

                {{-- Jadikan foto utama --}}
                @unless ($image->is_primary)
                    <form
                        action="{{ route('hotel-admin.hotels.images.primary', [$hotel->id, $image->id]) }}"
                        method="POST">

                        @csrf
                        @method('PATCH')

                        <button type="submit" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-star me-1"></i>
                            Jadikan Foto Utama
                        </button>
                    </form>
                @endunless

                {{-- Arsipkan foto --}}
                <form
                    action="{{ route('hotel-admin.hotels.images.archive', [$hotel->id, $image->id]) }}"
                    method="POST"
                    onsubmit="return confirmArchiveHotelImage(event, {{ $image->id }});">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-archive me-1"></i>
                        Arsipkan Foto
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
