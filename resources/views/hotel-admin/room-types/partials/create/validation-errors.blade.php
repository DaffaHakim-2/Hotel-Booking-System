{{-- Notifikasi validasi --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">

        <div class="fw-semibold mb-2">
            <i class="bi bi-exclamation-circle me-1"></i>
            Terdapat kesalahan pada input:
        </div>

        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button" class="btn-close"
            data-bs-dismiss="alert" aria-label="Close"></button>

    </div>
@endif