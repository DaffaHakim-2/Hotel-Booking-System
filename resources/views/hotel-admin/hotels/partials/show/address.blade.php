
{{-- Informasi Alamat --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Informasi Alamat</h5>

        <div class="row g-4">
            <div class="col-12">
                <small class="text-secondary">Alamat Lengkap</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->address }}
                </p>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Kota</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->city }}
                </p>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Provinsi</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->province }}
                </p>
            </div>

            <div class="col-md-4">
                <small class="text-secondary">Kode Pos</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->postal_code ?: '-' }}
                </p>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Negara</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->country }}
                </p>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Koordinat</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->latitude ?? '-' }},
                    {{ $hotel->longitude ?? '-' }}
                </p>
            </div>
        </div>
    </div>
</div>
