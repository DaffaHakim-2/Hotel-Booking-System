<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Foundation\Auth\User as Authenticatable;

use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel yang digunakan model.
     */
    protected $table = 'tbl_users';

    /**
     * Kolom yang dapat diisi secara mass assignment.
     */
    protected $fillable = [
        'role_id',
        'first_name',
        'last_name',
        'email',
        'password',
        'phone',
        'profile_image',
        'must_change_password',
        'archived',
    ];

    /**
     * Kolom yang disembunyikan saat data pengguna diserialisasi.
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Konversi tipe data atribut.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'archived' => 'datetime',
        ];
    }

    /**
     * Relasi: pengguna memiliki satu role.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }
    // Relasi user dengan hotel yang dikelolanya
    public function hotels(): HasMany
    {
        return $this->hasMany(Hotel::class, 'hotel_admin_id');
    }
    // Daftar pengajuan hotel yang dibuat oleh Customer.
    public function hotelApplications(): HasMany
    {
        return $this->hasMany(HotelApplication::class, 'applicant_id');
    }

    // Daftar pengajuan hotel yang diperiksa oleh Super Admin.
    public function reviewedHotelApplications(): HasMany
    {
        return $this->hasMany(HotelApplication::class, 'reviewed_by');
    }
}
