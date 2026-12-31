@extends('layouts.app')

@section('title', 'Manajemen Fasilitas')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    @include('hotel-admin.facilities.partials.header')

    {{-- Notifikasi --}}
    @include('hotel-admin.facilities.partials.alerts')

    {{-- Ringkasan fasilitas --}}
    @include('hotel-admin.facilities.partials.summary')

    {{-- Tabel fasilitas --}}
    @include('hotel-admin.facilities.partials.table')

</div>
@endsection

@push('scripts')
    @include('hotel-admin.facilities.partials.scripts')
@endpush