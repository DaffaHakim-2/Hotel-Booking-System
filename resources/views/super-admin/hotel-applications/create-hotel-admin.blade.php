@extends('layouts.app')

@section('title', 'Buat Akun Hotel Admin')

@section('content')
<div class="container py-4">

    {{-- Header halaman --}}
    <div class="mb-4">
        <a href="{{ route('hotel-applications.show', $application->id) }}"
           class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i>
            Kembali ke Detail Pengajuan
        </a>

        <h3 class="fw-bold mb-1">Buat Akun Hotel Admin</h3>
        <p class="text-muted mb-0">
            Buat akun pengelola dan data hotel berdasarkan pengajuan yang telah disetujui.
        </p>
    </div>

    {{-- Informasi hotel --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-building me-2 text-primary"></i>
                Informasi Hotel
            </h5>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">Nama Hotel</small>
                    <div class="fw-semibold">{{ $application->hotel_name }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Email Hotel</small>
                    <div>{{ $application->email ?: '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Nomor Telepon</small>
                    <div>{{ $application->phone ?: '-' }}</div>
                </div>

                <div class="col-md-6">
                    <small class="text-muted">Kota / Provinsi</small>
                    <div>{{ $application->city }}, {{ $application->province }}</div>
                </div>

                <div class="col-12">
                    <small class="text-muted">Alamat</small>
                    <div>{{ $application->address }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Form akun Hotel Admin --}}
    <form action="{{ route('hotel-applications.store-hotel-admin', $application->id) }}"
          method="POST">
        @csrf

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-semibold mb-1">
                    <i class="bi bi-person-gear me-2 text-primary"></i>
                    Pengaturan Akun Hotel Admin
                </h5>
                <p class="text-muted small mb-0">
                    Pilih apakah akan membuat akun baru atau menggunakan akun yang sudah tersedia.
                </p>
            </div>

            <div class="card-body">

                {{-- Jenis akun --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Pilihan Akun <span class="text-danger">*</span>
                    </label>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="border rounded-3 p-3 w-100 h-100">
                                <input type="radio"
                                       name="assignment_type"
                                       value="new"
                                       class="form-check-input me-2"
                                       {{ old('assignment_type', 'new') === 'new' ? 'checked' : '' }}>

                                <span class="fw-semibold">Buat Akun Baru</span>

                                <small class="text-muted d-block mt-1">
                                    Sistem membuat akun Hotel Admin baru dengan password sementara.
                                </small>
                            </label>
                        </div>

                        <div class="col-md-6">
                            <label class="border rounded-3 p-3 w-100 h-100">
                                <input type="radio"
                                       name="assignment_type"
                                       value="existing"
                                       class="form-check-input me-2"
                                       {{ old('assignment_type') === 'existing' ? 'checked' : '' }}>

                                <span class="fw-semibold">Gunakan Akun yang Ada</span>

                                <small class="text-muted d-block mt-1">
                                    Gunakan akun Hotel Admin yang sudah terdaftar.
                                </small>
                            </label>
                        </div>
                    </div>

                    @error('assignment_type')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Form akun baru --}}
                <div id="new-account-section">
                    <h6 class="fw-semibold mb-3">Informasi Akun Baru</h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">
                                Nama Depan <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="first_name"
                                   class="form-control @error('first_name') is-invalid @enderror"
                                   value="{{ old('first_name') }}"
                                   placeholder="Masukkan nama depan"
                                   maxlength="100"
                                   autofocus>

                            @error('first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Nama Belakang <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   name="last_name"
                                   class="form-control @error('last_name') is-invalid @enderror"
                                   value="{{ old('last_name') }}"
                                   placeholder="Masukkan nama belakang"
                                   maxlength="100">

                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">
                                Email Login <span class="text-danger">*</span>
                            </label>
                            <input type="email"
                                   name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}"
                                   placeholder="contoh@email.com"
                                   maxlength="255">

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Nomor Telepon</label>
                            <input type="text"
                                   name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone') }}"
                                   placeholder="Contoh: 081234567890"
                                   maxlength="20">

                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="alert alert-info d-flex align-items-start gap-2 mt-4 mb-0">
                        <i class="bi bi-info-circle-fill mt-1"></i>
                        <div class="small">
                            Password sementara akan dibuat otomatis setelah formulir disimpan.
                            Hotel Admin wajib mengganti password tersebut saat login pertama.
                        </div>
                    </div>
                </div>

                {{-- Pilih akun yang sudah ada --}}
                <div id="existing-account-section" class="d-none">
                    <h6 class="fw-semibold mb-3">Pilih Akun Hotel Admin</h6>

                    <label class="form-label">
                        Akun Hotel Admin <span class="text-danger">*</span>
                    </label>

                    <select name="hotel_admin_id"
                            class="form-select @error('hotel_admin_id') is-invalid @enderror">
                        <option value="">-- Pilih Akun Hotel Admin --</option>

                        @foreach ($hotelAdmins as $admin)
                            <option value="{{ $admin->id }}"
                                {{ (string) old('hotel_admin_id') === (string) $admin->id ? 'selected' : '' }}>
                                {{ $admin->first_name }} {{ $admin->last_name }}
                                ({{ $admin->email }})
                            </option>
                        @endforeach
                    </select>

                    @error('hotel_admin_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if ($hotelAdmins->isEmpty())
                        <div class="alert alert-warning small mt-3 mb-0">
                            Belum ada akun Hotel Admin aktif. Silakan pilih Buat Akun Baru.
                        </div>
                    @endif
                </div>

            </div>
        </div>

        {{-- Tombol tindakan --}}
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <a href="{{ route('hotel-applications.show', $application->id) }}"
               class="btn btn-outline-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-circle me-1"></i>
                Buat Akun dan Data Hotel
            </button>
        </div>

    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const assignmentInputs = document.querySelectorAll(
        'input[name="assignment_type"]'
    );

    const newSection = document.getElementById('new-account-section');
    const existingSection = document.getElementById('existing-account-section');

    const newInputs = newSection.querySelectorAll('input');
    const existingSelect = existingSection.querySelector('select');

    function toggleAccountSection() {
        const selected = document.querySelector(
            'input[name="assignment_type"]:checked'
        )?.value;

        const isNew = selected === 'new';

        newSection.classList.toggle('d-none', !isNew);
        existingSection.classList.toggle('d-none', isNew);

        newInputs.forEach(input => {
            input.disabled = !isNew;
        });

        existingSelect.disabled = isNew;
    }

    assignmentInputs.forEach(input => {
        input.addEventListener('change', toggleAccountSection);
    });

    toggleAccountSection();
});
</script>
@endpush
