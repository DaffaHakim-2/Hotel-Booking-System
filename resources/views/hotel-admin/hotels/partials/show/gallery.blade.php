
{{-- Galeri Foto Hotel --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Galeri Foto Hotel</h5>
                <small class="text-secondary">
                    Foto-foto hotel yang ditampilkan kepada pengunjung.
                </small>
            </div>

            <a href="{{ route('hotel-admin.hotels.images.index', $hotel->id) }}"
                class="btn btn-outline-primary btn-sm">
                <i class="bi bi-images me-1"></i>
                Kelola Semua Foto
            </a>
        </div>

        @if ($hotel->images->isNotEmpty())

            <div class="row g-3">
                @foreach ($hotel->images->take(6) as $image)
                    <div class="col-6 col-md-4 col-lg-2">
                        <div class="position-relative">

                            <img src="{{ asset('storage/' . $image->image_path) }}"
                                alt="{{ $image->image_caption ?: 'Foto hotel' }}"
                                class="img-fluid rounded-3 w-100"
                                style="height: 140px; object-fit: cover;">

                            @if ($image->is_primary)
                                <span class="badge bg-success position-absolute top-0 start-0 m-2">
                                    <i class="bi bi-star-fill me-1"></i>
                                    Utama
                                </span>
                            @endif

                        </div>

                        <p class="small text-secondary mt-2 mb-0 text-truncate"
                            title="{{ $image->image_caption ?: 'Tanpa keterangan' }}">
                            {{ $image->image_caption ?: 'Tanpa keterangan' }}
                        </p>
                    </div>
                @endforeach
            </div>

            @if ($hotel->images->count() > 6)
                <p class="text-secondary small mt-3 mb-0">
                    Menampilkan 6 dari {{ $hotel->images->count() }} foto hotel.
                    Buka Kelola Semua Foto untuk melihat foto lainnya.
                </p>
            @endif

        @else
            <div class="text-center py-4">
                <i class="bi bi-images text-secondary"
                    style="font-size: 2.5rem;"></i>

                <p class="fw-semibold mt-2 mb-1">
                    Belum Ada Foto Hotel
                </p>

                <p class="text-secondary small mb-3">
                    Silakan tambahkan foto hotel agar informasi hotel lebih menarik.
                </p>

                <a href="{{ route('hotel-admin.hotels.images.index', $hotel->id) }}"
                    class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambahkan Foto
                </a>
            </div>
        @endif

    </div>
</div>
