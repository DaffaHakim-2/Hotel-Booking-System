
{{-- Ringkasan tipe kamar --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">

        <div class="d-flex align-items-center gap-3">

            <div class="bg-primary-subtle text-primary rounded p-3">
                <i class="bi bi-door-open fs-4"></i>
            </div>

            <div>
                <div class="text-muted small">
                    Total Tipe Kamar Aktif
                </div>

                <h5 class="fw-bold mb-0">
                    {{ $roomTypes->total() }} Tipe Kamar
                </h5>
            </div>

        </div>

    </div>
</div>
