
{{-- Kontak Hotel --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Kontak Hotel</h5>
    </div>

    <div class="card-body">
        <div class="row g-3">

            {{-- Nomor Telepon --}}
            <div class="col-md-6">
                <label for="phone" class="form-label fw-semibold">
                    Nomor Telepon
                </label>

                <input type="text"
                    name="phone"
                    id="phone"
                    class="form-control @error('phone') is-invalid @enderror"
                    value="{{ old('phone', $hotel->phone) }}"
                    placeholder="Contoh: 081234567890"
                    maxlength="20">

                @error('phone')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Email Hotel --}}
            <div class="col-md-6">
                <label for="email" class="form-label fw-semibold">
                    Email Hotel
                </label>

                <input type="email"
                    name="email"
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $hotel->email) }}"
                    placeholder="Contoh: hotel@email.com"
                    maxlength="255">

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>
</div>
