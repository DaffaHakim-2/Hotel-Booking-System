
{{-- Tabel daftar kamar fisik --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h6 class="fw-bold mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Daftar Kamar Fisik
        </h6>
    </div>

    <div class="card-body p-0">

        @if ($rooms->isEmpty())

            <div class="text-center py-5 px-3">
                <i class="bi bi-door-closed text-muted"
                   style="font-size: 3rem;"></i>

                <h6 class="fw-bold mt-3">Belum Ada Kamar Fisik</h6>

                <p class="text-muted mb-3">
                    Tambahkan kamar fisik untuk tipe kamar yang tersedia di hotel ini.
                </p>

                <a href="{{ route('hotel-admin.rooms.create', $hotel->id) }}"
                   class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Kamar
                </a>
            </div>

        @else

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No.</th>
                            <th>Nomor Kamar</th>
                            <th>Tipe Kamar</th>
                            <th>Lantai</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($rooms as $index => $room)
                            <tr>

                                <td class="ps-3">
                                    {{ $rooms->firstItem() + $index }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $room->room_number }}
                                    </span>
                                </td>

                                <td>
                                    {{ $room->roomType->room_type_name ?? '-' }}
                                </td>

                                <td>
                                    {{ $room->floor ?: '-' }}
                                </td>

                                <td>
                                    @if ($room->status === 'active')
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        {{-- Tombol edit --}}
                                        <a href="{{ route('hotel-admin.rooms.edit', [
                                                'hotelId' => $hotel->id,
                                                'roomId' => $room->id
                                            ]) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit kamar">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        {{-- Tombol arsip --}}
                                        <form action="{{ route('hotel-admin.rooms.archive', [
                                                    'hotelId' => $hotel->id,
                                                    'roomId' => $room->id
                                                ]) }}"
                                              method="POST"
                                              class="archive-form">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Arsipkan kamar">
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

            {{-- Pagination --}}
            <div class="p-3">
                {{ $rooms->links() }}
            </div>

        @endif

    </div>
</div>
