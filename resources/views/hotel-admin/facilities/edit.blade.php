@extends('layouts.app')

@section('title', 'Edit Fasilitas')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h4 class="mb-1">Edit Fasilitas</h4>

        <p class="text-muted mb-0">
            Perbarui informasi fasilitas yang sudah terdaftar.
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

            <form action="{{ route('hotel-admin.facilities.update', $facility->id) }}"
                  method="POST"
                  class="facility-form">

                @csrf
                @method('PUT')

                @include('hotel-admin.facilities.partials.form-fields')

                @php
                    $submitLabel = 'Simpan Perubahan';
                @endphp

                @include('hotel-admin.facilities.partials.form-actions')

            </form>

        </div>
    </div>

</div>
@endsection

@push('scripts')
    @include('hotel-admin.facilities.partials.edit.scripts')
@endpush