
{{-- Input formulir tambah kamar fisik --}}
<div class="row g-3">

    {{-- Tipe kamar --}}
    <div class="col-12">
        <label for="room_type_id" class="form-label fw-semibold">
            Tipe Kamar <span class="text-danger">*</span>
        </label>

        <select name="room_type_id"
                id="room_type_id"
                class="form-select @error('room_type_id') is-invalid @enderror"
                required
                autofocus>

            <option value="">Pilih Tipe Kamar</option>

            @foreach ($roomTypes as $roomType)
                <option value="{{ $roomType->id }}"
                    {{ old('room_type_id') == $roomType->id ? 'selected' : '' }}>
                    {{ $roomType->room_type_name }}
                </option>
            @endforeach

        </select>

        @error('room_type_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($roomTypes->isEmpty())
            <div class="form-text text-danger">
                Belum ada tipe kamar aktif. Tambahkan tipe kamar terlebih dahulu.
            </div>
        @else
            <div class="form-text">
                Pilih tipe kamar yang sesuai dengan kamar fisik ini.
            </div>
        @endif
    </div>

    {{-- Nomor kamar --}}
    <div class="col-12 col-md-6">
        <label for="room_number" class="form-label fw-semibold">
            Nomor Kamar <span class="text-danger">*</span>
        </label>

        <input type="text"
               name="room_number"
               id="room_number"
               class="form-control @error('room_number') is-invalid @enderror"
               value="{{ old('room_number') }}"
               placeholder="Contoh: 101, 102, A01"
               maxlength="20"
               required>

        @error('room_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Lantai --}}
    <div class="col-12 col-md-6">
        <label for="floor" class="form-label fw-semibold">
            Lantai
        </label>

        <input type="text"
               name="floor"
               id="floor"
               class="form-control @error('floor') is-invalid @enderror"
               value="{{ old('floor') }}"
               placeholder="Contoh: 1, 2, Ground Floor"
               maxlength="20">

        @error('floor')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Status kamar --}}
    <div class="col-12">
        <label for="status" class="form-label fw-semibold">
            Status Kamar <span class="text-danger">*</span>
        </label>

        <select name="status"
                id="status"
                class="form-select @error('status') is-invalid @enderror"
                required>

            <option value="active"
                {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="inactive"
                {{ old('status') === 'inactive' ? 'selected' : '' }}>
                Tidak Aktif
            </option>

        </select>

        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        <div class="form-text">
            Kamar tidak aktif tidak dapat digunakan sebagai kamar tersedia.
        </div>
    </div>

</div>
