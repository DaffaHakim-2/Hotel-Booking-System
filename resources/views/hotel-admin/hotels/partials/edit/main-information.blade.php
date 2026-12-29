
{{-- Informasi Utama Hotel --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Informasi Utama</h5>
    </div>

    <div class="card-body">

        {{-- Nama Hotel --}}
        <div class="mb-3">
            <label for="hotel_name" class="form-label fw-semibold">
                Nama Hotel <span class="text-danger">*</span>
            </label>

            <input type="text"
                name="hotel_name"
                id="hotel_name"
                class="form-control @error('hotel_name') is-invalid @enderror"
                value="{{ old('hotel_name', $hotel->hotel_name) }}"
                placeholder="Masukkan nama hotel"
                maxlength="150"
                autofocus
                required>

            @error('hotel_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Deskripsi Hotel --}}
        <div class="mb-0">
            <label for="description" class="form-label fw-semibold">
                Deskripsi Hotel
            </label>

            <textarea name="description"
                id="description"
                rows="4"
                class="form-control @error('description') is-invalid @enderror"
                placeholder="Jelaskan fasilitas dan keunggulan hotel">{{ old('description', $hotel->description) }}</textarea>

            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </div>
</div>
