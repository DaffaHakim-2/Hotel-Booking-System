
@extends('layouts.app')

@section('title', 'Detail Hotel')

@section('content')
<div class="container py-4">

    {{-- Notifikasi --}}
    @include('hotel-admin.hotels.partials.alerts')

    {{-- Header --}}
    @include('hotel-admin.hotels.partials.show.header')

    {{-- Galeri Foto Hotel --}}
    @include('hotel-admin.hotels.partials.show.gallery')

    {{-- Informasi Umum --}}
    @include('hotel-admin.hotels.partials.show.general-information')

    {{-- Informasi Alamat --}}
    @include('hotel-admin.hotels.partials.show.address')

    {{-- Informasi Kontak --}}
    @include('hotel-admin.hotels.partials.show.contact')

    {{-- Informasi Waktu Operasional --}}
    @include('hotel-admin.hotels.partials.show.operational-hours')

</div>
@endsection
