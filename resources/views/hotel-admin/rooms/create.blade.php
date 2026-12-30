
@extends('layouts.app')

@section('title', 'Tambah Kamar Fisik')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    @include('hotel-admin.rooms.partials.create.header')

    {{-- Notifikasi validasi --}}
    @include('hotel-admin.rooms.partials.create.validation-errors')

    {{-- Form tambah kamar --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('hotel-admin.rooms.store', $hotel->id) }}"
                  method="POST"
                  id="roomForm">

                @csrf

                @include('hotel-admin.rooms.partials.create.form-fields')

                @include('hotel-admin.rooms.partials.create.form-actions')

            </form>

        </div>
    </div>

</div>
@endsection
@push('scripts')
<script>
    document.getElementById('roomForm').addEventListener('submit', function (event) {
        if (this.dataset.confirmed === 'true') {
            return;
        }

        event.preventDefault();

        const form = this;

        Swal.fire({
            title: 'Simpan Kamar?',
            text: 'Pastikan informasi kamar fisik yang dimasukkan sudah benar.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#0d6efd',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Periksa Kembali',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.dataset.confirmed = 'true';
                form.requestSubmit();
            }
        });
    });
</script>
@endpush