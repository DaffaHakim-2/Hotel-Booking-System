@extends('layouts.app')

@section('title', 'Register - Hotel Booking System')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-7">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <i class="bi bi-person-plus display-3 text-primary"></i>
                        <h2 class="fw-bold mt-3">Buat Akun Customer</h2>
                        <p class="text-secondary">
                            Daftar untuk mulai mencari dan memesan hotel.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Registrasi belum berhasil.</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('register.process') }}" method="POST">
                        @csrf

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="first_name" class="form-label fw-semibold">
                                    Nama Depan <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="first_name"
                                    id="first_name"
                                    class="form-control @error('first_name') is-invalid @enderror"
                                    placeholder="Nama depan"
                                    value="{{ old('first_name') }}"
                                    autocomplete="given-name"
                                    autofocus
                                    required
                                >

                                @error('first_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="last_name" class="form-label fw-semibold">
                                    Nama Belakang <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="last_name"
                                    id="last_name"
                                    class="form-control @error('last_name') is-invalid @enderror"
                                    placeholder="Nama belakang"
                                    value="{{ old('last_name') }}"
                                    autocomplete="family-name"
                                    required
                                >

                                @error('last_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label fw-semibold">
                                    Email <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="email"
                                    name="email"
                                    id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="contoh@email.com"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                >

                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="phone" class="form-label fw-semibold">
                                    Nomor WhatsApp
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    id="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="Contoh: 081234567890"
                                    value="{{ old('phone') }}"
                                    autocomplete="tel"
                                >

                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">
                                    Password <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    id="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    placeholder="Minimal 8 karakter"
                                    autocomplete="new-password"
                                    required
                                >

                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label fw-semibold">
                                    Konfirmasi Password <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="password"
                                    name="password_confirmation"
                                    id="password_confirmation"
                                    class="form-control"
                                    placeholder="Ulangi password"
                                    autocomplete="new-password"
                                    required
                                >
                            </div>

                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-person-plus me-2"></i>
                                Daftar Sekarang
                            </button>
                        </div>

                    </form>

                    <div class="text-center mt-4">
                        <span class="text-secondary">
                            Sudah memiliki akun?
                        </span>
                        <a href="{{ route('login') }}" class="fw-semibold">
                            Login
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>
@endsection
