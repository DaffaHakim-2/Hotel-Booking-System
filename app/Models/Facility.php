<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Facility extends Model
{
    protected $table = 'tbl_facilities';

    protected $fillable = [
        'facility_name',
        'description',
        'archived',
    ];

    protected function casts(): array
    {
        return [
            'archived' => 'datetime',
        ];
    }

    /**
     * Relasi ke tipe-tipe kamar yang menggunakan fasilitas ini.
     */
    public function roomTypes(): BelongsToMany
    {
        return $this->belongsToMany(
            RoomType::class,
            'tbl_room_type_facilities',
            'facility_id',
            'room_type_id'
        )->withTimestamps();
    }
}
