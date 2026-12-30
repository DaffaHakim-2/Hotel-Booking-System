
{{-- Ringkasan jumlah kamar fisik --}}
<div class="row g-3 mb-4">

    {{-- Total kamar --}}
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-primary bg-opacity-10 text-primary
                            d-flex align-items-center justify-content-center"
                     style="width: 48px; height: 48px;">
                    <i class="bi bi-door-closed fs-4"></i>
                </div>

                <div>
                    <p class="text-muted small mb-1">Total Kamar</p>
                    <h4 class="fw-bold mb-0">{{ $totalRooms }}</h4>
                </div>

            </div>
        </div>
    </div>

    {{-- Kamar aktif --}}
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-success bg-opacity-10 text-success
                            d-flex align-items-center justify-content-center"
                     style="width: 48px; height: 48px;">
                    <i class="bi bi-check-circle fs-4"></i>
                </div>

                <div>
                    <p class="text-muted small mb-1">Kamar Aktif</p>
                    <h4 class="fw-bold mb-0">{{ $activeRooms }}</h4>
                </div>

            </div>
        </div>
    </div>

    {{-- Kamar tidak aktif --}}
    <div class="col-12 col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center gap-3">

                <div class="rounded-circle bg-secondary bg-opacity-10 text-secondary
                            d-flex align-items-center justify-content-center"
                     style="width: 48px; height: 48px;">
                    <i class="bi bi-pause-circle fs-4"></i>
                </div>

                <div>
                    <p class="text-muted small mb-1">Kamar Tidak Aktif</p>
                    <h4 class="fw-bold mb-0">{{ $inactiveRooms }}</h4>
                </div>

            </div>
        </div>
    </div>

</div>
