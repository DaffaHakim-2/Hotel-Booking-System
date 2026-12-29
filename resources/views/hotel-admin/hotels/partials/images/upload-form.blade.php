
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h5 class="fw-semibold mb-0">
            <i class="bi bi-cloud-arrow-up me-2"></i>
            Upload Foto Hotel
        </h5>
    </div>

    <div class="card-body">
        <form
            action="{{ route('hotel-admin.hotels.images.store', $hotel->id) }}"
            method="POST"
            enctype="multipart/form-data"
            onsubmit="return confirmUploadHotelImage(event);">

            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label for="image" class="form-label">
                        Pilih Foto <span class="text-danger">*</span>
                    </label>

                    <input
                        type="file"
                        name="image"
                        id="image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                        autofocus>

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                    </small>
                </div>

                <div class="col-md-6">
                    <label for="image_caption" class="form-label">
                        Keterangan Foto
                    </label>

                    <input
                        type="text"
                        name="image_caption"
                        id="image_caption"
                        class="form-control"
                        placeholder="Contoh: Tampilan depan hotel"
                        value="{{ old('image_caption') }}"
                        maxlength="255">
                </div>

            </div>

            <div class="d-flex justify-content-end mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-upload me-1"></i>
                    Upload Foto
                </button>
            </div>

        </form>
    </div>
</div>
