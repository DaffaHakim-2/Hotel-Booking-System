@extends('layouts.app')

@section('title', 'Ganti Password - Hotel Booking System')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <i class="bi bi-shield-lock display-3 text-primary"></i>

                        <h2 class="fw-bold mt-3">
                            Ganti Password
                        </h2>

                        <p class="text-secondary">
                            Silakan ganti password sementara sebelum melanjutkan.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label fw-semibold">
                                Password Saat Ini *
                            </label>

                            <input
                                type="password"
                                name="current_password"
                                id="current_password"
                                class="form-control"
                                placeholder="Masukkan password sementara"
                                autocomplete="current-password"
                                autofocus
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">
                                Password Baru *
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label fw-semibold">
                                Konfirmasi Password Baru *
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                placeholder="Ulangi password baru"
                                autocomplete="new-password"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100 py-2">
                            Simpan Password Baru
                        </button>
                    </form>

                    <form action="{{ route('logout') }}" method="POST" class="mt-3">
                        @csrf

                        <button type="submit" class="btn btn-outline-secondary w-100">
                            Logout
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection
