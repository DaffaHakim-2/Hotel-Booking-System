
{{-- Daftar tipe kamar --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Daftar Tipe Kamar</h5>
    </div>

    <div class="card-body p-0">

        @if ($roomTypes->isNotEmpty())

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Nama Tipe Kamar</th>
                            <th>Harga Dasar</th>
                            <th>Kapasitas</th>
                            <th>Luas Kamar</th>
                            <th>Tempat Tidur</th>
                            <th>Jumlah Kamar</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($roomTypes as $index => $roomType)
                            <tr>

                                <td class="ps-3">
                                    {{ $roomTypes->firstItem() + $index }}
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $roomType->room_type_name }}
                                    </div>

                                    <div class="small text-muted">
                                        {{ $roomType->description
                                            ? \Illuminate\Support\Str::limit($roomType->description, 60)
                                            : 'Tidak ada deskripsi' }}
                                    </div>
                                </td>

                                <td class="text-nowrap">
                                    Rp {{ number_format($roomType->base_price, 0, ',', '.') }}
                                </td>

                                <td class="text-nowrap">
                                    <div>
                                        <i class="bi bi-person me-1"></i>
                                        {{ $roomType->max_adults }} Dewasa
                                    </div>

                                    <div class="small text-muted">
                                        <i class="bi bi-person me-1"></i>
                                        {{ $roomType->max_children }} Anak
                                    </div>
                                </td>

                                <td class="text-nowrap">
                                    {{ $roomType->room_size
                                        ? $roomType->room_size . ' m²'
                                        : '-' }}
                                </td>

                                <td>
                                    {{ $roomType->bed_type ?: '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-info-subtle text-info-emphasis">
                                        {{ $roomType->rooms_count }} Kamar
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Edit --}}
                                        <a href="{{ route('hotel-admin.room-types.edit', [
                                                $hotel->id,
                                                $roomType->id
                                            ]) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit Tipe Kamar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- Arsip --}}
                                        <form
                                            action="{{ route('hotel-admin.room-types.archive', [
                                                $hotel->id,
                                                $roomType->id
                                            ]) }}"
                                            method="POST"
                                            class="archive-form">

                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Arsipkan Tipe Kamar">
                                                <i class="bi bi-archive"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        @else

            {{-- Kondisi belum ada tipe kamar --}}
            <div class="text-center py-5">

                <i class="bi bi-door-closed fs-1 text-muted"></i>

                <h5 class="fw-bold mt-3">
                    Belum Ada Tipe Kamar
                </h5>

                <p class="text-muted mb-3">
                    Hotel ini belum memiliki tipe kamar.
                </p>

                <a href="{{ route('hotel-admin.room-types.create', $hotel->id) }}"
                    class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Tambah Tipe Kamar
                </a>

            </div>

        @endif

    </div>
</div>

{{-- Pagination --}}
@if ($roomTypes->hasPages())
    <div class="mt-4">
        {{ $roomTypes->links() }}
    </div>
@endif
