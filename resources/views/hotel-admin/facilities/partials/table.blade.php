<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">
            <i class="bi bi-list-ul me-2"></i>
            Daftar Fasilitas
        </h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th width="5%">No.</th>
                        <th width="25%">Nama Fasilitas</th>
                        <th>Deskripsi</th>
                        <th width="15%" class="text-center">
                            Digunakan pada Tipe Kamar
                        </th>
                        <th width="15%" class="text-center">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($facilities as $facility)
                        <tr>
                            <td>
                                {{ $facilities->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $facility->facility_name }}
                            </td>

                            <td>
                                @if ($facility->description)
                                    {{ \Illuminate\Support\Str::limit($facility->description, 100) }}
                                @else
                                    <span class="text-muted">
                                        Tidak ada deskripsi
                                    </span>
                                @endif
                            </td>

                            <td class="text-center">
                                <span class="badge bg-info text-dark">
                                    {{ $facility->room_types_count }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    {{-- Tombol edit --}}
                                    <a href="{{ route('hotel-admin.facilities.edit', $facility->id) }}"
                                       class="btn btn-sm btn-warning"
                                       title="Edit Fasilitas">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- Form arsip --}}
                                    <form action="{{ route('hotel-admin.facilities.archive', $facility->id) }}"
                                          method="POST"
                                          class="archive-facility-form">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-danger"
                                                title="Arsipkan Fasilitas">
                                            <i class="bi bi-archive"></i>
                                        </button>

                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">

                                <i class="bi bi-inbox fs-1 text-muted"></i>

                                <p class="text-muted mb-0 mt-2">
                                    Belum ada fasilitas yang terdaftar.
                                </p>

                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if ($facilities->hasPages())
            <div class="d-flex justify-content-end mt-3">
                {{ $facilities->links() }}
            </div>
        @endif

    </div>
</div>