    {{-- Informasi tipe kamar --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-door-open me-2"></i>
            Informasi Tipe Kamar
        </h6>
    </div>

    <div class="card-body p-4">

        <div class="row g-3">

            {{-- Nama tipe kamar --}}
            <div class="col-md-6">
                <label for="room_type_name" class="form-label fw-semibold">
                    Nama Tipe Kamar <span class="text-danger">*</span>
                </label>

                <input type="text"
                    name="room_type_name"
                    id="room_type_name"
                    class="form-control @error('room_type_name') is-invalid @enderror"
                    value="{{ old('room_type_name', $roomType->room_type_name) }}"
                    placeholder="Contoh: Deluxe Room"
                    maxlength="100"
                    required
                    autofocus>

                @error('room_type_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Jenis tempat tidur --}}
            <div class="col-md-6">
                <label for="bed_type" class="form-label fw-semibold">
                    Jenis Tempat Tidur
                </label>

                <input type="text"
                    name="bed_type"
                    id="bed_type"
                    class="form-control @error('bed_type') is-invalid @enderror"
                    value="{{ old('bed_type', $roomType->bed_type) }}"
                    placeholder="Contoh: King Bed / Twin Bed"
                    maxlength="100">

                @error('bed_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="col-12">
                <label for="description" class="form-label fw-semibold">
                    Deskripsi
                </label>

                <textarea name="description"
                    id="description"
                    rows="4"
                    class="form-control @error('description') is-invalid @enderror"
                    placeholder="Jelaskan fasilitas dan karakteristik tipe kamar ini...">{{ old('description', $roomType->description) }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

    </div>

</div>

{{-- Harga dan kapasitas --}}
<div class="card border-0 shadow-sm mb-4">

    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-cash-stack me-2"></i>
            Harga dan Kapasitas
        </h6>
    </div>

    <div class="card-body p-4">

        <div class="row g-3">

            {{-- Harga dasar --}}
            <div class="col-md-4">
                <label for="base_price_display" class="form-label fw-semibold">
                    Harga Dasar per Malam (Rp) <span class="text-danger">*</span>
                </label>

                <input type="text"
                    id="base_price_display"
                    class="form-control @error('base_price') is-invalid @enderror"
                    value="{{ old('base_price') !== null
                        ? 'Rp' . number_format((float) old('base_price'), 2, ',', '.')
                        : 'Rp' . number_format((float) $roomType->base_price, 2, ',', '.') }}"
                    placeholder="Contoh: Rp500.000,00"
                    inputmode="decimal"
                    autocomplete="off"
                    required>

                {{-- Nilai numerik untuk Laravel --}}
                <input type="hidden"
                    name="base_price"
                    id="base_price"
                    value="{{ old('base_price', $roomType->base_price) }}">

                @error('base_price')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kapasitas dewasa --}}
            <div class="col-md-4">
                <label for="max_adults" class="form-label fw-semibold">
                    Maksimal Orang Dewasa <span class="text-danger">*</span>
                </label>

                <input type="number"
                    name="max_adults"
                    id="max_adults"
                    class="form-control @error('max_adults') is-invalid @enderror"
                    value="{{ old('max_adults', $roomType->max_adults) }}"
                    placeholder="Contoh: 2"
                    min="1"
                    max="255"
                    required>

                @error('max_adults')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kapasitas anak --}}
            <div class="col-md-4">
                <label for="max_children" class="form-label fw-semibold">
                    Maksimal Anak-anak <span class="text-danger">*</span>
                </label>

                <input type="number"
                    name="max_children"
                    id="max_children"
                    class="form-control @error('max_children') is-invalid @enderror"
                    value="{{ old('max_children', $roomType->max_children) }}"
                    placeholder="Contoh: 1"
                    min="0"
                    max="255"
                    required>

                @error('max_children')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Luas kamar --}}
            <div class="col-md-6">
                <label for="room_size" class="form-label fw-semibold">
                    Luas Kamar (m²)
                </label>

                <input type="number"
                    name="room_size"
                    id="room_size"
                    class="form-control @error('room_size') is-invalid @enderror"
                    value="{{ old('room_size', $roomType->room_size) }}"
                    placeholder="Contoh: 24"
                    min="0.01"
                    step="0.01">

                @error('room_size')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>

        <div class="form-text mt-3">
            <span class="text-danger">*</span> Wajib diisi.
        </div>

    </div>

</div>