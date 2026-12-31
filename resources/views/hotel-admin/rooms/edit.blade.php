@extends('layouts.app')

@section('title', 'Edit Kamar Fisik')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    @include('hotel-admin.rooms.partials.edit.header')

    {{-- Notifikasi validasi --}}
    @include('hotel-admin.rooms.partials.edit.validation-errors')

    {{-- Form edit kamar --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('hotel-admin.rooms.update', [
                        'hotelId' => $hotel->id,
                        'roomId' => $room->id
                    ]) }}"
                  method="POST"
                  id="roomForm">

                @csrf
                @method('PUT')

                @include('hotel-admin.rooms.partials.edit.form-fields')

                @include('hotel-admin.rooms.partials.edit.form-actions')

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
            title: 'Simpan Perubahan?',
            text: 'Pastikan perubahan informasi kamar fisik sudah benar.',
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