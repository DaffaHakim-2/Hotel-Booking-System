
{{-- Informasi Waktu Check-in dan Check-out --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">
            Informasi Check-in dan Check-out
        </h5>

        <div class="row g-4">
            <div class="col-md-6">
                <small class="text-secondary">Waktu Check-in</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->check_in_time ? \Carbon\Carbon::parse($hotel->check_in_time)->format('H:i') : '-' }}
                </p>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Waktu Check-out</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->check_out_time ? \Carbon\Carbon::parse($hotel->check_out_time)->format('H:i') : '-' }}
                </p>
            </div>
        </div>
    </div>
</div>
