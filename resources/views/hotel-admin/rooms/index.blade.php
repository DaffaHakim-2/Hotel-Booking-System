
@extends('layouts.app')

@section('title', 'Manajemen Kamar Fisik')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    @include('hotel-admin.rooms.partials.header')

    {{-- Notifikasi --}}
    @include('hotel-admin.rooms.partials.alerts')

    {{-- Ringkasan kamar --}}
    @include('hotel-admin.rooms.partials.summary')

    {{-- Tabel kamar --}}
    @include('hotel-admin.rooms.partials.table')

</div>
@endsection

@push('scripts')
    @include('hotel-admin.rooms.partials.scripts')
@endpush
