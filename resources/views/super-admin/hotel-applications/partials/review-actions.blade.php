
@if (in_array($application->status, ['pending', 'revision'], true))
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <div class="mb-4">
                    <h5 class="fw-bold mb-1">
                        <i class="bi bi-clipboard-check me-2"></i>
                        Tindakan Peninjauan
                    </h5>
                    <p class="text-muted mb-0">
                        Tentukan hasil peninjauan terhadap pengajuan hotel ini.
                    </p>
                </div>

                <div class="row g-4">

                    {{-- Form Minta Revisi --}}
                    <div class="col-12 col-lg-6">
                        <div class="border rounded-3 p-3 h-100">
                            <h6 class="fw-bold text-primary mb-2">
                                <i class="bi bi-pencil-square me-1"></i>
                                Minta Revisi
                            </h6>

                            <p class="text-muted small">
                                Kirim catatan kepada Customer mengenai informasi
                                atau dokumen yang perlu diperbaiki.
                            </p>

                            <form
                                action="{{ route('hotel-applications.request-revision', $application->id) }}"
                                method="POST"
                                class="js-confirm-action"
                                data-title="Kirim Permintaan Revisi?"
                                data-text="Permintaan revisi akan dikirim kepada Customer."
                                data-icon="question"
                                data-confirm-text="Ya, Kirim Revisi"
                                data-confirm-color="#0d6efd"
                            >
                                @csrf

                                <div class="mb-3">
                                    <label for="revision_notes" class="form-label">
                                        Catatan Revisi <span class="text-danger">*</span>
                                    </label>

                                    <textarea
                                        name="revision_notes"
                                        id="revision_notes"
                                        class="form-control"
                                        rows="4"
                                        maxlength="2000"
                                        placeholder="Tuliskan bagian yang perlu diperbaiki..."
                                        required
                                    >{{ old('revision_notes') }}</textarea>

                                    @error('revision_notes')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="bi bi-send me-1"></i>
                                    Kirim Permintaan Revisi
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Form Tolak Pengajuan --}}
                    <div class="col-12 col-lg-6">
                        <div class="border border-danger-subtle rounded-3 p-3 h-100">
                            <h6 class="fw-bold text-danger mb-2">
                                <i class="bi bi-x-circle me-1"></i>
                                Tolak Pengajuan
                            </h6>

                            <p class="text-muted small">
                                Tolak pengajuan apabila tidak memenuhi persyaratan
                                dan tidak dapat dilanjutkan.
                            </p>

                            <form
                                action="{{ route('hotel-applications.reject', $application->id) }}"
                                method="POST"
                                class="js-confirm-action"
                                data-title="Tolak Pengajuan?"
                                data-text="Apakah kamu yakin ingin menolak pengajuan hotel ini?"
                                data-icon="warning"
                                data-confirm-text="Ya, Tolak"
                                data-confirm-color="#dc3545"
                            >
                                @csrf

                                <div class="mb-3">
                                    <label for="rejection_reason" class="form-label">
                                        Alasan Penolakan <span class="text-danger">*</span>
                                    </label>

                                    <textarea
                                        name="rejection_reason"
                                        id="rejection_reason"
                                        class="form-control"
                                        rows="4"
                                        maxlength="2000"
                                        placeholder="Tuliskan alasan penolakan..."
                                        required
                                    >{{ old('rejection_reason') }}</textarea>

                                    @error('rejection_reason')
                                        <div class="text-danger small mt-1">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-danger">
                                    <i class="bi bi-x-lg me-1"></i>
                                    Tolak Pengajuan
                                </button>
                            </form>
                        </div>
                    </div>

                    {{-- Form Setujui Pengajuan --}}
                    <div class="col-12">
                        <div class="border border-success-subtle rounded-3 p-3">
                            <div class="d-flex flex-column flex-md-row
                                        justify-content-between align-items-md-center gap-3">

                                <div>
                                    <h6 class="fw-bold text-success mb-1">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Setujui Pengajuan
                                    </h6>

                                    <p class="text-muted small mb-0">
                                        Setujui pengajuan apabila informasi hotel
                                        dan seluruh dokumen persyaratan sudah sesuai.
                                    </p>
                                </div>

                                <form
                                    action="{{ route('hotel-applications.approve', $application->id) }}"
                                    method="POST"
                                    class="js-confirm-action"
                                    data-title="Setujui Pengajuan?"
                                    data-text="Apakah kamu yakin ingin menyetujui pengajuan hotel ini?"
                                    data-icon="success"
                                    data-confirm-text="Ya, Setujui"
                                    data-confirm-color="#198754"
                                >
                                    @csrf

                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-lg me-1"></i>
                                        Setujui Pengajuan
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endif
