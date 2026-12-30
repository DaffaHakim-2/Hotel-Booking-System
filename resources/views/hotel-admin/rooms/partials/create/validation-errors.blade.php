
{{-- Menampilkan kesalahan validasi --}}
@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">

        <div class="fw-bold mb-2">
            <i class="bi bi-exclamation-triangle me-2"></i>
            Terdapat kesalahan pada formulir:
        </div>

        <ul class="mb-0 ps-4">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"
                aria-label="Close"></button>

    </div>
@endif
