
{{-- Informasi Umum --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4">Informasi Umum</h5>

        <div class="row g-4">
            <div class="col-md-6">
                <small class="text-secondary">Nama Hotel</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->hotel_name }}
                </p>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Slug</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->slug }}
                </p>
            </div>

            <div class="col-12">
                <small class="text-secondary">Deskripsi</small>
                <p class="mb-0">
                    {{ $hotel->description ?: 'Belum ada deskripsi hotel.' }}
                </p>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Kategori Bintang</small>
                <p class="fw-semibold mb-0">
                    {{ $hotel->star_rating ? $hotel->star_rating . ' Bintang' : 'Belum Terverifikasi' }}
                </p>
            </div>
        </div>
    </div>
</div>
