@extends('layouts.app')

@section('title', 'Manajemen Tipe Kamar')

@section('content')
<div class="container py-4">

    @include('hotel-admin.room-types.partials.header')

    @include('hotel-admin.room-types.partials.alerts')

    @include('hotel-admin.room-types.partials.summary')

    @include('hotel-admin.room-types.partials.table')

</div>
@endsection

@push('scripts')
    @include('hotel-admin.room-types.partials.scripts')
@endpush
