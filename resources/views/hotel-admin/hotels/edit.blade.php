@extends('layouts.app')

@section('title', 'Edit Informasi Hotel')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    @include('hotel-admin.hotels.partials.edit.header')

    {{-- Notifikasi validasi --}}
    @include('hotel-admin.hotels.partials.edit.validation-errors')

    {{-- Form edit informasi hotel --}}
    <form id="hotel-edit-form"
        action="{{ route('hotel-admin.hotels.update', $hotel->id) }}"
        method="POST">

        @csrf
        @method('PUT')

        {{-- Informasi utama --}}
        @include('hotel-admin.hotels.partials.edit.main-information')

        {{-- Alamat hotel --}}
        @include('hotel-admin.hotels.partials.edit.address')

        {{-- Kontak hotel --}}
        @include('hotel-admin.hotels.partials.edit.contact')

        {{-- Koordinat lokasi --}}
        @include('hotel-admin.hotels.partials.edit.location')

        {{-- Waktu operasional --}}
        @include('hotel-admin.hotels.partials.edit.operational-hours')

        {{-- Tombol aksi --}}
        @include('hotel-admin.hotels.partials.edit.form-actions')

    </form>

</div>

<script>
    function confirmHotelUpdate() {

        const form = document.getElementById('hotel-edit-form');

        if (typeof window.Swal === 'undefined') {
            alert('SweetAlert2 belum berhasil dimuat.');
            return;
        }

        window.Swal.fire({
            title: 'Simpan Perubahan?',
            text: 'Apakah Anda yakin ingin menyimpan perubahan informasi hotel ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
            customClass: {
                popup: 'hotel-swal-popup',
                title: 'hotel-swal-title',
                confirmButton: 'hotel-swal-button',
                cancelButton: 'hotel-swal-button'
            }
        }).then((result) => {

            if (result.isConfirmed) {
                form.submit();
            }

        });
    }
</script>
@endsection
