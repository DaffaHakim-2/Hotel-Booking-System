<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HotelController;

use App\Http\Controllers\HotelAdmin\RoomController;
use App\Http\Controllers\HotelAdmin\RoomTypeController;
use App\Http\Controllers\HotelAdmin\FacilityController;
use App\Http\Controllers\HotelAdmin\HotelImageController;


use App\Http\Controllers\HotelAdmin\HotelController as HotelAdminHotelController;
use App\Http\Controllers\Customer\HotelApplicationController as CustomerHotelApplicationController;
use App\Http\Controllers\SuperAdmin\HotelApplicationController as SuperAdminHotelApplicationController;

use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('pages.home');
})->name('home');

// Route untuk pengguna yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});

// Route untuk pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Pergantian password wajib
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])
        ->name('password.change');

    Route::put('/change-password', [AuthController::class, 'updatePassword'])
        ->name('password.update');

    // Redirect dashboard berdasarkan role
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Dashboard hanya dapat diakses setelah password diperbarui
    Route::middleware('password.changed')->group(function () {

    // Dashboard Super Admin
    Route::middleware('role:Super Admin')->group(function () {

        Route::get('/super-admin/dashboard', [DashboardController::class, 'superAdmin'])
            ->name('super-admin.dashboard');

        Route::get('/hotels', [HotelController::class, 'index'])
            ->name('hotels.index');

        // Daftar pengajuan hotel.
        Route::get('/hotel-applications', [SuperAdminHotelApplicationController::class, 'index'])
            ->name('hotel-applications.index');

        // Detail pengajuan hotel.
        Route::get('/hotel-applications/{application}', [SuperAdminHotelApplicationController::class, 'show'])
            ->name('hotel-applications.show');

        // Meminta revisi pengajuan.
        Route::post('/hotel-applications/{application}/request-revision', [SuperAdminHotelApplicationController::class, 'requestRevision'])
            ->name('hotel-applications.request-revision');

        // Menyetujui pengajuan hotel.
        Route::post('/hotel-applications/{application}/approve', [SuperAdminHotelApplicationController::class, 'approve'])
            ->name('hotel-applications.approve');

        // Menolak pengajuan hotel.
        Route::post('/hotel-applications/{application}/reject', [SuperAdminHotelApplicationController::class, 'reject'])
            ->name('hotel-applications.reject');
        // Pembuatan akun Hotel Admin dan data hotel.
        Route::get('/hotel-applications/{application}/create-hotel-admin',[SuperAdminHotelApplicationController::class, 'createHotelAdmin'])
            ->name('hotel-applications.create-hotel-admin');

        Route::post('/hotel-applications/{application}/create-hotel-admin',[SuperAdminHotelApplicationController::class, 'storeHotelAdmin'])
            ->name('hotel-applications.store-hotel-admin');
            
        // Melihat dokumen persyaratan.
        Route::get('/hotel-applications/{application}/documents/{document}', [SuperAdminHotelApplicationController::class, 'viewDocument'])
            ->name('hotel-applications.documents.view');
    });

    // Dashboard Hotel Admin
    Route::middleware('role:Hotel Admin')->group(function () {

        // Dashboard Hotel Admin.
        Route::get('/hotel-admin/dashboard', [DashboardController::class, 'hotelAdmin'])
            ->name('hotel-admin.dashboard');

        // Daftar hotel yang dikelola Hotel Admin.
        Route::get('/hotel-admin/hotels', [HotelAdminHotelController::class, 'index'])
            ->name('hotel-admin.hotels.index');

        // Manajemen foto hotel.
        Route::get('/hotel-admin/hotels/{hotelId}/images', [HotelImageController::class, 'index'])
            ->name('hotel-admin.hotels.images.index');

        Route::post('/hotel-admin/hotels/{hotelId}/images', [HotelImageController::class, 'store'])
            ->name('hotel-admin.hotels.images.store');

        Route::put('/hotel-admin/hotels/{hotelId}/images/{imageId}', [HotelImageController::class, 'update'])
            ->name('hotel-admin.hotels.images.update');

        Route::patch('/hotel-admin/hotels/{hotelId}/images/{imageId}/primary', [HotelImageController::class, 'setPrimary'])
            ->name('hotel-admin.hotels.images.primary');

        Route::patch('/hotel-admin/hotels/{hotelId}/images/{imageId}/archive', [HotelImageController::class, 'archive'])
            ->name('hotel-admin.hotels.images.archive');
        // Manajemen Tipe Kamar
        Route::prefix('/hotel-admin/hotels/{hotelId}/room-types')
            ->name('hotel-admin.room-types.')
            ->controller(RoomTypeController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{roomTypeId}/edit', 'edit')->name('edit');
                Route::put('/{roomTypeId}', 'update')->name('update');
                Route::patch('/{roomTypeId}/archive', 'archive')->name('archive');
            });
            // Manajemen Kamar Fisik
        Route::prefix('/hotel-admin/hotels/{hotelId}/rooms')
            ->name('hotel-admin.rooms.')
            ->controller(RoomController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{roomId}/edit', 'edit')->name('edit');
                Route::put('/{roomId}', 'update')->name('update');
                Route::patch('/{roomId}/archive', 'archive')->name('archive');
            });
        // Manajemen Fasilitas Hotel
        // Manajemen Fasilitas Hotel.
        Route::prefix('/hotel-admin/facilities')
            ->name('hotel-admin.facilities.')
            ->controller(FacilityController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{facilityId}/edit', 'edit')->name('edit');
                Route::put('/{facilityId}', 'update')->name('update');
                Route::patch('/{facilityId}/archive', 'archive')->name('archive');
            });
        // Detail hotel.
        Route::get('/hotel-admin/hotels/{id}', [HotelAdminHotelController::class, 'show'])
            ->name('hotel-admin.hotels.show');

        // Form edit informasi hotel.
        Route::get('/hotel-admin/hotels/{id}/edit', [HotelAdminHotelController::class, 'edit'])
            ->name('hotel-admin.hotels.edit');

        // Memperbarui informasi hotel.
        Route::put('/hotel-admin/hotels/{id}', [HotelAdminHotelController::class, 'update'])
            ->name('hotel-admin.hotels.update');

    });

        // Dashboard Customer
        Route::middleware('role:Customer')->group(function () {

            Route::get('/customer/dashboard', [DashboardController::class, 'customer'])
                ->name('customer.dashboard');

            // Daftar pengajuan hotel.
            Route::get('/customer/hotel-applications', [CustomerHotelApplicationController::class, 'index'])
                ->name('customer.hotel-applications.index');

            // Form pengajuan hotel.
            Route::get('/customer/hotel-applications/create', [CustomerHotelApplicationController::class, 'create'])
                ->name('customer.hotel-applications.create');

            // Menyimpan pengajuan hotel.
            Route::post('/customer/hotel-applications', [CustomerHotelApplicationController::class, 'store'])
                ->name('customer.hotel-applications.store');
                // Form perbaikan pengajuan hotel.
            Route::get('/customer/hotel-applications/{application}/edit', [CustomerHotelApplicationController::class,'edit'])
                ->name('customer.hotel-applications.edit');

            // Menyimpan perbaikan dan mengirim ulang pengajuan.
            Route::put('/customer/hotel-applications/{application}', [CustomerHotelApplicationController::class,'update'])
                ->name('customer.hotel-applications.update');
                    });
    });
});
