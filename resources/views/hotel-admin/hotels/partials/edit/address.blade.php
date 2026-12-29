
{{-- Alamat Hotel --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Alamat Hotel</h5>
    </div>

    <div class="card-body">
        {{-- Alamat Lengkap --}}
        <div class="mb-3">
            <label for="address" class="form-label fw-semibold">
                Alamat Lengkap <span class="text-danger">*</span>
            </label>

            <textarea name="address"
                id="address"
                rows="3"
                class="form-control @error('address') is-invalid @enderror"
                placeholder="Masukkan alamat lengkap hotel"
                required>{{ old('address', $hotel->address) }}</textarea>

            @error('address')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row g-3">
            {{-- Kota --}}
            <div class="col-md-6">
                <label for="city" class="form-label fw-semibold">
                    Kota <span class="text-danger">*</span>
                </label>

                <input type="text"
                    name="city"
                    id="city"
                    class="form-control @error('city') is-invalid @enderror"
                    value="{{ old('city', $hotel->city) }}"
                    placeholder="Contoh: Jakarta Selatan"
                    required>

                @error('city')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Provinsi --}}
            <div class="col-md-6">
                <label for="province" class="form-label fw-semibold">
                    Provinsi <span class="text-danger">*</span>
                </label>

                <input type="text"
                    name="province"
                    id="province"
                    class="form-control @error('province') is-invalid @enderror"
                    value="{{ old('province', $hotel->province) }}"
                    placeholder="Contoh: DKI Jakarta"
                    required>

                @error('province')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Kode Pos --}}
            <div class="col-md-6">
                <label for="postal_code" class="form-label fw-semibold">
                    Kode Pos
                </label>

                <input type="text"
                    name="postal_code"
                    id="postal_code"
                    class="form-control @error('postal_code') is-invalid @enderror"
                    value="{{ old('postal_code', $hotel->postal_code) }}"
                    placeholder="Masukkan kode pos"
                    maxlength="10">

                @error('postal_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Negara --}}
            <div class="col-md-6">
                <label for="country" class="form-label fw-semibold">
                    Negara <span class="text-danger">*</span>
                </label>

                <input type="text"
                    name="country"
                    id="country"
                    class="form-control @error('country') is-invalid @enderror"
                    value="{{ old('country', $hotel->country) }}"
                    placeholder="Contoh: Indonesia"
                    required>

                @error('country')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>
