
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-images me-2"></i>
                Galeri Foto Hotel
            </h5>

            <span class="badge bg-secondary">
                {{ $images->total() }} Foto
            </span>
        </div>
    </div>

    <div class="card-body">

        @forelse ($images as $image)

            @include('hotel-admin.hotels.partials.images.image-card', [
                'image' => $image
            ])

        @empty

            <div class="text-center py-5">
                <i class="bi bi-images text-muted"
                    style="font-size: 3rem;"></i>

                <h5 class="mt-3">Belum Ada Foto Hotel</h5>

                <p class="text-muted mb-0">
                    Silakan upload foto hotel melalui form di atas.
                </p>
            </div>

        @endforelse

        {{-- Pagination --}}
        @if ($images->hasPages())
            <div class="mt-4">
                {{ $images->links() }}
            </div>
        @endif

    </div>
</div>
