@extends('layouts.app')

@section('title', 'Detail Pengajuan Hotel')

@section('content')
<div class="container py-4">

    {{-- Notifikasi --}}
    @include('super-admin.hotel-applications.partials.alerts')

    {{-- Header halaman --}}
    @include('super-admin.hotel-applications.partials.header')

    {{-- Ringkasan pengajuan --}}
    @include('super-admin.hotel-applications.partials.summary')

    <div class="row g-4">

        {{-- Informasi hotel --}}
        @include('super-admin.hotel-applications.partials.hotel-information')

        {{-- Informasi pemohon --}}
        @include('super-admin.hotel-applications.partials.applicant-information')

        {{-- Dokumen --}}
        @include('super-admin.hotel-applications.partials.documents')

        {{-- Hasil peninjauan --}}
        @include('super-admin.hotel-applications.partials.review-result')

        {{-- Tindakan peninjauan --}}
        @include('super-admin.hotel-applications.partials.review-actions')

        {{-- Akun Hotel Admin --}}
        @include('super-admin.hotel-applications.partials.hotel-admin-account')

    </div>
</div>
@endsection

@push('scripts')
    @include('super-admin.hotel-applications.partials.scripts')
@endpush