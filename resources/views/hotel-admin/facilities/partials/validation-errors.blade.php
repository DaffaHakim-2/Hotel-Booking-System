@if ($errors->any())
    <div class="alert alert-danger" role="alert">

        <div class="fw-semibold mb-2">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Terdapat kesalahan pada pengisian formulir:
        </div>

        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>
@endif