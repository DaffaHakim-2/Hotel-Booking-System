<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class RoomType extends Model
{
    protected $table = 'tbl_room_types';

    protected $fillable = [
        'hotel_id',
        'room_type_name',
        'description',
        'base_price',
        'max_adults',
        'max_children',
        'room_size',
        'bed_type',
        'archived',
    ];

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'room_size' => 'decimal:2',
            'archived' => 'datetime',
        ];
    }

    /**
     * Relasi ke hotel pemilik tipe kamar.
     */
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    /**
     * Relasi ke kamar fisik.
     */
    public function rooms(): HasMany
    {
        return $this->hasMany(Room::class, 'room_type_id');
    }

    /**
     * Relasi ke fasilitas tipe kamar.
     */
    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(
            Facility::class,
            'tbl_room_type_facilities',
            'room_type_id',
            'facility_id'
        )->withTimestamps();
    }
}
