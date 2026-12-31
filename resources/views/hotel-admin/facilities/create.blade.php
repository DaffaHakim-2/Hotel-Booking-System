@extends('layouts.app')

@section('title', 'Tambah Fasilitas')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h4 class="mb-1">Tambah Fasilitas</h4>

        <p class="text-muted mb-0">
            Tambahkan fasilitas baru yang dapat digunakan pada tipe kamar hotel.
        </p>
    </div>

    @include('hotel-admin.facilities.partials.validation-errors')

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                Informasi Fasilitas
            </h5>
        </div>

        <div class="card-body">

            <form action="{{ route('hotel-admin.facilities.store') }}"
                  method="POST"
                  class="facility-form">

                @csrf

                @include('hotel-admin.facilities.partials.form-fields')

                @php
                    $submitLabel = 'Simpan Fasilitas';
                @endphp

                @include('hotel-admin.facilities.partials.form-actions')

            </form>

        </div>
    </div>

</div>
@endsection

@push('scripts')
    @include('hotel-admin.facilities.partials.create.scripts')
@endpush