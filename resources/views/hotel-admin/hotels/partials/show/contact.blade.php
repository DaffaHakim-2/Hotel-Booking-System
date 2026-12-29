
{{-- Informasi Kontak --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Informasi Kontak</h5>

        <div class="row g-4">
            <div class="col-md-6">
                <small class="text-secondary">Nomor Telepon</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->phone ?: '-' }}
                </p>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Email Hotel</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->email ?: '-' }}
                </p>
            </div>
        </div>
    </div>
</div>
