<div class="row g-3">

    {{-- Tipe Kamar --}}
    <div class="col-md-6">
        <label for="room_type_id" class="form-label">
            Tipe Kamar <span class="text-danger">*</span>
        </label>

        <select name="room_type_id"
                id="room_type_id"
                class="form-select @error('room_type_id') is-invalid @enderror"
                required
                autofocus>

            <option value="">-- Pilih Tipe Kamar --</option>

            @foreach ($roomTypes as $roomType)
                <option value="{{ $roomType->id }}"
                    {{ old('room_type_id', $room->room_type_id) == $roomType->id ? 'selected' : '' }}>
                    {{ $roomType->room_type_name }}
                </option>
            @endforeach

        </select>

        @error('room_type_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nomor Kamar --}}
    <div class="col-md-6">
        <label for="room_number" class="form-label">
            Nomor Kamar <span class="text-danger">*</span>
        </label>

        <input type="text"
               name="room_number"
               id="room_number"
               class="form-control @error('room_number') is-invalid @enderror"
               value="{{ old('room_number', $room->room_number) }}"
               placeholder="Contoh: 101"
               maxlength="20"
               required>

        @error('room_number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Lantai --}}
    <div class="col-md-6">
        <label for="floor" class="form-label">
            Lantai
        </label>

        <input type="text"
               name="floor"
               id="floor"
               class="form-control @error('floor') is-invalid @enderror"
               value="{{ old('floor', $room->floor) }}"
               placeholder="Contoh: 1 atau Ground Floor"
               maxlength="20">

        @error('floor')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Status --}}
    <div class="col-md-6">
        <label for="status" class="form-label">
            Status Kamar <span class="text-danger">*</span>
        </label>

        <select name="status"
                id="status"
                class="form-select @error('status') is-invalid @enderror"
                required>

            <option value="active"
                {{ old('status', $room->status) == 'active' ? 'selected' : '' }}>
                Aktif
            </option>

            <option value="inactive"
                {{ old('status', $room->status) == 'inactive' ? 'selected' : '' }}>
                Tidak Aktif
            </option>

        </select>

        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>