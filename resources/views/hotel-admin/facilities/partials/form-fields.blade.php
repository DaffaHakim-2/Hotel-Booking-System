{{-- Nama fasilitas --}}
<div class="mb-3">

    <label for="facility_name" class="form-label">
        Nama Fasilitas <span class="text-danger">*</span>
    </label>

    <input type="text"
           name="facility_name"
           id="facility_name"
           class="form-control @error('facility_name') is-invalid @enderror"
           value="{{ old('facility_name', $facility->facility_name ?? '') }}"
           placeholder="Contoh: WiFi Gratis"
           maxlength="100"
           required
           autofocus>

    @error('facility_name')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

</div>

{{-- Deskripsi fasilitas --}}
<div class="mb-3">

    <label for="description" class="form-label">
        Deskripsi
    </label>

    <textarea name="description"
              id="description"
              rows="4"
              class="form-control @error('description') is-invalid @enderror"
              placeholder="Masukkan deskripsi fasilitas (opsional)">{{ old('description', $facility->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror

    <small class="text-muted">
        Deskripsi dapat dikosongkan jika tidak diperlukan.
    </small>

</div>