<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelImage extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = 'tbl_hotel_images';

    // Kolom yang boleh diisi melalui mass assignment
    protected $fillable = [
        'hotel_id',
        'image_path',
        'image_caption',
        'is_primary',
        'archived',
    ];

    // Konversi tipe data
    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'archived' => 'datetime',
        ];
    }

    // Relasi foto dengan hotel
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }
}
