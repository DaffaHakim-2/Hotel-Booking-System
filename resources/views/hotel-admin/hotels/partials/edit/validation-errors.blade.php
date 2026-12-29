
{{-- Menampilkan ringkasan kesalahan validasi --}}
@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-2">
            Terdapat kesalahan pada form:
        </div>

        <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
