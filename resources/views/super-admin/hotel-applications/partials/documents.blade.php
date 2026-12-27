<div class="col-12">
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-file-earmark-text fs-4 text-primary me-2"></i>
                <h5 class="fw-bold mb-0">Dokumen Persyaratan</h5>
            </div>

            <hr>

            @forelse ($application->documents as $document)
                <div class="d-flex flex-column flex-md-row
                            justify-content-between align-items-md-center
                            border rounded p-3 mb-3">

                    <div class="d-flex align-items-center mb-2 mb-md-0">
                        <i class="bi bi-file-earmark-pdf fs-3 text-danger me-3"></i>

                        <div>
                            <div class="fw-semibold">
                                {{ $document->document_type === 'business_license'
                                    ? 'Surat Izin Usaha'
                                    : 'Bukti Kepemilikan' }}
                            </div>

                            <div class="text-muted small">
                                {{ $document->original_filename }}
                            </div>

                            <div class="text-muted small">
                                Diunggah:
                                {{ $document->uploaded_at
                                    ? \Carbon\Carbon::parse($document->uploaded_at)->format('d-m-Y H:i')
                                    : '-' }}
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('hotel-applications.documents.view', [
                            $application->id,
                            $document->id
                        ]) }}"
                       target="_blank"
                       class="btn btn-sm btn-outline-primary">

                        <i class="bi bi-eye me-1"></i>
                        Lihat Dokumen
                    </a>

                </div>
            @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-file-earmark-x fs-1"></i>
                    <p class="mb-0 mt-2">
                        Belum ada dokumen yang diunggah.
                    </p>
                </div>
            @endforelse

        </div>
    </div>
</div>