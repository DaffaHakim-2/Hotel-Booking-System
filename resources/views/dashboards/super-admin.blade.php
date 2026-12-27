@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('content')
    <div class="container py-5">
        <h2 class="fw-bold">Super Admin Dashboard</h2>
        <p class="text-secondary">
            Selamat datang, {{ auth()->user()->first_name }}.
        </p>

        <div class="alert alert-primary">
            Kamu login sebagai Super Admin.
        </div>

    <div class="container py-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-building text-primary fs-1"></i>
                    </div>

                    <div>
                        <h5 class="fw-bold mb-1">Manajemen Hotel</h5>
                        <p class="text-secondary mb-0">
                            Lihat dan kelola data hotel yang terdaftar.
                        </p>
                    </div>
                </div>

                <a href="{{ route('hotels.index') }}"
                class="btn btn-primary mt-3">
                    Kelola Hotel
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
