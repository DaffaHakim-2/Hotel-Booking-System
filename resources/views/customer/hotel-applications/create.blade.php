
@extends('layouts.app')

@section('title', 'Ajukan Pendaftaran Hotel')

@section('content')
<div class="container py-5">

    {{-- Header --}}
    <div class="mb-4">
        <a href="{{ route('customer.hotel-applications.index') }}"
           class="text-decoration-none text-secondary">
            <i class="bi bi-arrow-left me-2"></i>
            Kembali ke Pengajuan Hotel
        </a>

        <h2 class="fw-bold mt-3 mb-1">Ajukan Pendaftaran Hotel</h2>
        <p class="text-secondary mb-0">
            Lengkapi informasi hotel dan unggah dokumen persyaratan
            untuk mengajukan pendaftaran hotel.
        </p>
    </div>

    {{-- Informasi --}}
    <div class="alert alert-info border-0">
        <i class="bi bi-info-circle me-2"></i>
        Pastikan seluruh informasi dan dokumen yang kamu berikan benar.
        Pengajuan akan diperiksa oleh Super Admin.
    </div>
    
    {{-- Pesan error validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Pengajuan belum dapat dikirim.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Pesan error penyimpanan --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif
    <form action="{{ route('customer.hotel-applications.store') }}"
      method="POST"
      enctype="multipart/form-data">
        @csrf

        {{-- Informasi Hotel --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-building me-2 text-primary"></i>
                    Informasi Hotel
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="row g-3">

                    <div class="col-12">
                        <label for="hotel_name" class="form-label">
                            Nama Hotel <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="hotel_name"
                               id="hotel_name"
                               class="form-control"
                               placeholder="Masukkan nama hotel"
                               value="{{ old('hotel_name') }}"
                               maxlength="150"
                               autofocus
                               required>
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">
                            Deskripsi Hotel
                        </label>
                        <textarea name="description"
                                  id="description"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Jelaskan informasi singkat mengenai hotel">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label">
                            Alamat Lengkap <span class="text-danger">*</span>
                        </label>
                        <textarea name="address"
                                  id="address"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Masukkan alamat lengkap hotel"
                                  required>{{ old('address') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label for="city" class="form-label">
                            Kota/Kabupaten <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="city"
                               id="city"
                               class="form-control"
                               placeholder="Contoh: Tangerang"
                               value="{{ old('city') }}"
                               maxlength="100"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label for="province" class="form-label">
                            Provinsi <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="province"
                               id="province"
                               class="form-control"
                               placeholder="Contoh: Banten"
                               value="{{ old('province') }}"
                               maxlength="100"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label for="postal_code" class="form-label">
                            Kode Pos
                        </label>
                        <input type="text"
                               name="postal_code"
                               id="postal_code"
                               class="form-control"
                               placeholder="Masukkan kode pos"
                               value="{{ old('postal_code') }}"
                               maxlength="10">
                    </div>

                    <div class="col-md-6">
                        <label for="country" class="form-label">
                            Negara <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="country"
                               id="country"
                               class="form-control"
                               value="{{ old('country', 'Indonesia') }}"
                               maxlength="100"
                               required>
                    </div>

                </div>
            </div>
        </div>

        {{-- Kontak Hotel --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-telephone me-2 text-primary"></i>
                    Kontak Hotel
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="phone" class="form-label">
                            Nomor Telepon
                        </label>
                        <input type="tel"
                               name="phone"
                               id="phone"
                               class="form-control"
                               placeholder="Contoh: 081234567890"
                               value="{{ old('phone') }}"
                               maxlength="20">
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">
                            Email Hotel
                        </label>
                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control"
                               placeholder="Contoh: info@hotel.com"
                               value="{{ old('email') }}"
                               maxlength="255">
                    </div>

                </div>
            </div>
        </div>

        {{-- Dokumen Persyaratan --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-file-earmark-text me-2 text-primary"></i>
                    Dokumen Persyaratan
                </h5>
            </div>

            <div class="card-body p-4">

                <p class="text-secondary">
                    Unggah kedua dokumen berikut sebagai persyaratan
                    pendaftaran hotel.
                </p>

                <div class="mb-4">
                    <label for="business_license" class="form-label fw-semibold">
                        1. NIB / Dokumen Legalitas Usaha
                        <span class="text-danger">*</span>
                    </label>

                    <input type="file"
                           name="business_license"
                           id="business_license"
                           class="form-control"
                           accept=".pdf,.jpg,.jpeg,.png"
                           required>

                    <div class="form-text">
                        Format PDF, JPG, JPEG, atau PNG.
                    </div>
                </div>

                <div>
                    <label for="ownership_proof" class="form-label fw-semibold">
                        2. Bukti Kepemilikan / Pengelolaan Hotel
                        <span class="text-danger">*</span>
                    </label>

                    <input type="file"
                           name="ownership_proof"
                           id="ownership_proof"
                           class="form-control"
                           accept=".pdf,.jpg,.jpeg,.png"
                           required>

                    <div class="form-text">
                        Format PDF, JPG, JPEG, atau PNG.
                    </div>
                </div>

            </div>
        </div>

        {{-- Tombol --}}
        <div class="d-flex flex-column flex-sm-row justify-content-end gap-2">
            <a href="{{ route('customer.hotel-applications.index') }}"
               class="btn btn-light border">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-send me-2"></i>
                Kirim Pengajuan
            </button>
        </div>

    </form>

</div>
@endsection
