@extends('layouts.app')

@section('title', 'Manajemen Foto Hotel')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    @include('hotel-admin.hotels.partials.images.header')

    {{-- Notifikasi --}}
    @include('hotel-admin.hotels.partials.images.alerts')

    {{-- Form upload foto --}}
    @include('hotel-admin.hotels.partials.images.upload-form')

    {{-- Galeri foto --}}
    @include('hotel-admin.hotels.partials.images.gallery')

</div>
@endsection


@push('scripts')
<script>
    /**
     * Preview foto baru sebelum disimpan.
     */
    function previewHotelImage(input, imageId) {
        if (!input.files || !input.files[0]) {
            return;
        }

        const file = input.files[0];
        const allowedTypes = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        if (!allowedTypes.includes(file.type)) {
            alert('Format foto harus JPG, JPEG, PNG, atau WEBP.');
            input.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran foto maksimal 5 MB.');
            input.value = '';
            return;
        }

        const preview = document.getElementById(
            'image-preview-' + imageId
        );

        if (preview) {
            preview.src = URL.createObjectURL(file);
        }
    }

    /**
     * Konfirmasi upload foto.
     */
    function confirmUploadHotelImage(event) {
        event.preventDefault();

        const form = event.currentTarget;

        if (!window.Swal) {
            alert('SweetAlert2 belum berhasil dimuat.');
            return false;
        }

        window.Swal.fire({
            title: 'Upload Foto?',
            text: 'Apakah kamu yakin ingin mengunggah foto hotel ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Upload',
            cancelButtonText: 'Batal',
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

        return false;
    }

    /**
     * Konfirmasi simpan perubahan foto.
     */
    function confirmSaveHotelImage(event) {
        event.preventDefault();

        const form = event.currentTarget;

        if (!window.Swal) {
            alert('SweetAlert2 belum berhasil dimuat.');
            return false;
        }

        window.Swal.fire({
            title: 'Simpan Perubahan?',
            text: 'Apakah kamu yakin ingin menyimpan perubahan foto ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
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

        return false;
    }

    /**
     * Konfirmasi arsip foto.
     */
    function confirmArchiveHotelImage(event, imageId) {
        event.preventDefault();

        const form = event.currentTarget;

        if (!window.Swal) {
            alert('SweetAlert2 belum berhasil dimuat.');
            return false;
        }

        window.Swal.fire({
            title: 'Arsipkan Foto?',
            text: 'Foto ini akan dipindahkan ke arsip dan tidak ditampilkan lagi di galeri aktif.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Arsipkan',
            cancelButtonText: 'Batal',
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

        return false;
    }
</script>
@endpush
