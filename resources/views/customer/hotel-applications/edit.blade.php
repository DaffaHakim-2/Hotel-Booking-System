@extends('layouts.app')

@section('title', 'Perbaiki Pengajuan Hotel')

@section('content')
<div class="container py-4">

    {{-- Header --}}
    <div class="d-flex flex-column flex-md-row justify-content-between
                align-items-md-center gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-1">Perbaiki Pengajuan Hotel</h3>
            <p class="text-muted mb-0">
                Perbarui informasi dan dokumen sesuai catatan pemeriksaan Super Admin.
            </p>
        </div>

        <a href="{{ route('customer.hotel-applications.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali
        </a>
    </div>

    {{-- Status pengajuan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="d-flex flex-column flex-md-row
                        justify-content-between align-items-md-center gap-3">

                <div>
                    <div class="text-muted small mb-1">Pengajuan Hotel</div>
                    <h5 class="fw-bold mb-1">
                        {{ $application->hotel_name }}
                    </h5>
                    <small class="text-muted">
                        Diajukan pada
                        {{ $application->created_at->format('d-m-Y H:i') }}
                    </small>
                </div>

                <span class="badge bg-info text-dark px-3 py-2 fs-6">
                    <i class="bi bi-pencil-square me-1"></i>
                    Perlu Revisi
                </span>

            </div>
        </div>
    </div>

    {{-- Catatan revisi --}}
    <div class="alert alert-info border-0 shadow-sm p-4 mb-4">

        <h6 class="fw-bold mb-2">
            <i class="bi bi-info-circle me-2"></i>
            Catatan Revisi dari Super Admin
        </h6>

        <p class="mb-0">
            {{ $application->revision_notes ?: 'Tidak ada catatan revisi.' }}
        </p>

    </div>

    {{-- Pesan error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Perbaikan belum dapat dikirim.</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        action="{{ route('customer.hotel-applications.update', $application->id) }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf
        @method('PUT')

        {{-- Informasi Hotel --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 px-4 pt-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-building text-primary me-2"></i>
                    Informasi Hotel
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="row g-3">

                    <div class="col-12">
                        <label for="hotel_name" class="form-label">
                            Nama Hotel <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="hotel_name"
                            id="hotel_name"
                            class="form-control @error('hotel_name') is-invalid @enderror"
                            value="{{ old('hotel_name', $application->hotel_name) }}"
                            placeholder="Masukkan nama hotel"
                            maxlength="150"
                            autofocus
                            required
                        >

                        @error('hotel_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">
                            Deskripsi Hotel
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="4"
                            placeholder="Jelaskan informasi singkat mengenai hotel"
                        >{{ old('description', $application->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="address" class="form-label">
                            Alamat Lengkap <span class="text-danger">*</span>
                        </label>

                        <textarea
                            name="address"
                            id="address"
                            class="form-control @error('address') is-invalid @enderror"
                            rows="3"
                            placeholder="Masukkan alamat lengkap hotel"
                            required
                        >{{ old('address', $application->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="city" class="form-label">
                            Kota/Kabupaten <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="city"
                            id="city"
                            class="form-control @error('city') is-invalid @enderror"
                            value="{{ old('city', $application->city) }}"
                            placeholder="Contoh: Tangerang"
                            maxlength="100"
                            required
                        >

                        @error('city')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="province" class="form-label">
                            Provinsi <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="province"
                            id="province"
                            class="form-control @error('province') is-invalid @enderror"
                            value="{{ old('province', $application->province) }}"
                            placeholder="Contoh: Banten"
                            maxlength="100"
                            required
                        >

                        @error('province')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="postal_code" class="form-label">
                            Kode Pos
                        </label>

                        <input
                            type="text"
                            name="postal_code"
                            id="postal_code"
                            class="form-control @error('postal_code') is-invalid @enderror"
                            value="{{ old('postal_code', $application->postal_code) }}"
                            placeholder="Masukkan kode pos"
                            maxlength="10"
                        >

                        @error('postal_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="country" class="form-label">
                            Negara <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="country"
                            id="country"
                            class="form-control @error('country') is-invalid @enderror"
                            value="{{ old('country', $application->country) }}"
                            maxlength="100"
                            required
                        >

                        @error('country')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Kontak Hotel --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 px-4 pt-4">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-telephone text-primary me-2"></i>
                    Kontak Hotel
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="phone" class="form-label">
                            Nomor Telepon
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            id="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $application->phone) }}"
                            placeholder="Contoh: 081234567890"
                            maxlength="20"
                        >

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label">
                            Email Hotel
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $application->email) }}"
                            placeholder="Contoh: info@hotel.com"
                            maxlength="255"
                        >

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>
        </div>

        {{-- Dokumen Persyaratan --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white border-0 px-4 pt-4">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-file-earmark-text text-primary me-2"></i>
                    Dokumen Persyaratan
                </h5>

                <p class="text-muted small mb-0">
                    Dokumen baru hanya perlu diunggah jika ingin mengganti dokumen sebelumnya.
                </p>
            </div>

            <div class="card-body p-4">

                {{-- NIB --}}
                <div class="mb-4">

                    <label for="business_license" class="form-label fw-semibold">
                        NIB / Dokumen Legalitas Usaha
                    </label>

                    @php
                        $businessLicense = $application->documents
                            ->where('document_type', 'business_license')
                            ->first();
                    @endphp

                    @if ($businessLicense)
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="d-flex align-items-center gap-3">

                                <i class="bi bi-file-earmark-pdf fs-3 text-danger"></i>

                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold">Dokumen saat ini</div>
                                    <small class="text-muted text-break">
                                        {{ $businessLicense->original_filename }}
                                    </small>
                                </div>

                            </div>
                        </div>
                    @endif

                    <input
                        type="file"
                        name="business_license"
                        id="business_license"
                        class="form-control @error('business_license') is-invalid @enderror"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >

                    @error('business_license')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Kosongkan jika dokumen tidak perlu diganti.
                        Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                    </div>

                </div>

                <hr class="text-muted opacity-25">

                {{-- Bukti Kepemilikan --}}
                <div>

                    <label for="ownership_proof" class="form-label fw-semibold">
                        Bukti Kepemilikan / Pengelolaan Hotel
                    </label>

                    @php
                        $ownershipProof = $application->documents
                            ->where('document_type', 'ownership_proof')
                            ->first();
                    @endphp

                    @if ($ownershipProof)
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="d-flex align-items-center gap-3">

                                <i class="bi bi-file-earmark-pdf fs-3 text-danger"></i>

                                <div class="flex-grow-1 min-w-0">
                                    <div class="fw-semibold">Dokumen saat ini</div>
                                    <small class="text-muted text-break">
                                        {{ $ownershipProof->original_filename }}
                                    </small>
                                </div>

                            </div>
                        </div>
                    @endif

                    <input
                        type="file"
                        name="ownership_proof"
                        id="ownership_proof"
                        class="form-control @error('ownership_proof') is-invalid @enderror"
                        accept=".pdf,.jpg,.jpeg,.png"
                    >

                    @error('ownership_proof')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Kosongkan jika dokumen tidak perlu diganti.
                        Format PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
                    </div>

                </div>

            </div>
        </div>

        {{-- Konfirmasi dan tombol --}}
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">

                <div class="d-flex align-items-start gap-2 mb-3">
                    <i class="bi bi-info-circle text-primary mt-1"></i>

                    <p class="text-muted small mb-0">
                        Setelah dikirim ulang, pengajuan akan kembali ke status
                        menunggu pemeriksaan Super Admin.
                    </p>
                </div>

                <div class="d-flex flex-column flex-sm-row
                            justify-content-end gap-2">

                    <a href="{{ route('customer.hotel-applications.index') }}"
                       class="btn btn-outline-secondary">
                        Batal
                    </a>

                    <button type="submit"
                            class="btn btn-primary"
                            onclick="return confirm('Kirim ulang perbaikan pengajuan hotel ini?')">

                        <i class="bi bi-send me-2"></i>
                        Simpan dan Kirim Ulang
                    </button>

                </div>

            </div>
        </div>

    </form>

</div>
@endsection
