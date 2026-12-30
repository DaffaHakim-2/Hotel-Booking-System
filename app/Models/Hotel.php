<?php

namespace App\Models;
use App\Models\HotelApplication;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Hotel extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'tbl_hotels';

    // Kolom yang boleh diisi melalui mass assignment
    protected $fillable = [
        'hotel_admin_id',
        'hotel_name',
        'slug',
        'description',
        'address',
        'city',
        'province',
        'postal_code',
        'country',
        'latitude',
        'longitude',
        'phone',
        'email',
        'star_rating',
        'check_in_time',
        'check_out_time',
        'archived',
        'hotel_application_id',
    ];
    /**
     * Pengajuan hotel yang menjadi asal data hotel ini.
     */
    public function hotelApplication()
    {
        return $this->belongsTo(HotelApplication::class);
    }
    // Konversi tipe data
    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:8',
            'longitude' => 'decimal:8',
            'star_rating' => 'integer',
            'archived' => 'datetime',
        ];
    }
    /**
     * Relasi hotel dengan seluruh foto hotel.
     */
    public function images(): HasMany
    {
        return $this->hasMany(HotelImage::class, 'hotel_id');
    }

    // Relasi hotel dengan Hotel Admin
    public function hotelAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hotel_admin_id');
    }
    /**
     * Relasi ke tipe-tipe kamar hotel.
     */
    public function roomTypes(): HasMany
    {
        return $this->hasMany(RoomType::class, 'hotel_id');
    }
    /**
     * Relasi ke kamar-kamar fisik hotel.
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'hotel_id');
    }
}
