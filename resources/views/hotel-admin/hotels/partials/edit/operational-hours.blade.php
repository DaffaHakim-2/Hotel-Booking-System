{{-- Waktu Check-in dan Check-out --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Waktu Check-in dan Check-out</h5>
    </div>

    <div class="card-body">
        <div class="row g-3">

            {{-- Waktu Check-in --}}
            <div class="col-md-6">
                <label for="check_in_time" class="form-label fw-semibold">
                    Waktu Check-in
                </label>

                <input type="time"
                    name="check_in_time"
                    id="check_in_time"
                    class="form-control @error('check_in_time') is-invalid @enderror"
                    value="{{ old('check_in_time', $hotel->check_in_time ? substr($hotel->check_in_time, 0, 5) : '') }}">

                @error('check_in_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Waktu Check-out --}}
            <div class="col-md-6">
                <label for="check_out_time" class="form-label fw-semibold">
                    Waktu Check-out
                </label>

                <input type="time"
                    name="check_out_time"
                    id="check_out_time"
                    class="form-control @error('check_out_time') is-invalid @enderror"
                    value="{{ old('check_out_time', $hotel->check_out_time ? substr($hotel->check_out_time, 0, 5) : '') }}">

                @error('check_out_time')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>
</div>
