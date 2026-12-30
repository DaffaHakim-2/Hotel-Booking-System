
@extends('layouts.app')

@section('title', 'Tambah Tipe Kamar')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    @include('hotel-admin.room-types.partials.create.header')

    {{-- Notifikasi validasi --}}
    @include('hotel-admin.room-types.partials.create.validation-errors')

    {{-- Form tambah tipe kamar --}}
    <form id="room-type-create-form"
        action="{{ route('hotel-admin.room-types.store', $hotel->id) }}"
        method="POST">

        @csrf

        {{-- Form input tipe kamar --}}
        @include('hotel-admin.room-types.partials.create.form-fields')

        {{-- Tombol aksi --}}
        @include('hotel-admin.room-types.partials.create.form-actions')

    </form>

</div>
@endsection

@push('scripts')
<script>
    // Konfirmasi penyimpanan tipe kamar.
    function confirmRoomTypeStore() {
        const form = document.getElementById('room-type-create-form');

        if (typeof window.Swal === 'undefined') {
            alert('SweetAlert2 belum berhasil dimuat.');
            return;
        }

        window.Swal.fire({
            title: 'Simpan Tipe Kamar?',
            text: 'Apakah Anda yakin ingin menambahkan tipe kamar ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Simpan',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                form.requestSubmit();
            }
        });
    }

    // Format harga otomatis ke Rupiah.
    document.addEventListener('DOMContentLoaded', function () {
        const displayInput = document.getElementById('base_price_display');
        const hiddenInput = document.getElementById('base_price');

        if (!displayInput || !hiddenInput) {
            return;
        }

        function parseRupiah(value) {
            const cleaned = value.replace(/[^0-9,]/g, '');

            if (cleaned.trim() === '') {
                return null;
            }

            const parts = cleaned.split(',');
            const integerPart = parts[0] || '0';
            const decimalPart = (parts[1] || '').slice(0, 2);

            return Number(
                integerPart.replace(/^0+(?=\d)/, '') +
                '.' +
                decimalPart.padEnd(2, '0')
            );
        }

        function formatRupiah(value) {
            return 'Rp' + value.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function updateHiddenValue() {
            const price = parseRupiah(displayInput.value);

            hiddenInput.value = price !== null && Number.isFinite(price)
                ? price.toFixed(2)
                : '';
        }

        displayInput.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9,]/g, '');
            updateHiddenValue();
        });

        displayInput.addEventListener('focus', function () {
            const price = parseRupiah(this.value);

            if (price !== null) {
                this.value = price.toFixed(2).replace('.', ',');
            }
        });

        displayInput.addEventListener('blur', function () {
            const price = parseRupiah(this.value);

            if (price === null) {
                this.value = '';
                hiddenInput.value = '';
                return;
            }

            this.value = formatRupiah(price);
            hiddenInput.value = price.toFixed(2);
        });

        updateHiddenValue();
    });
</script>
@endpush
