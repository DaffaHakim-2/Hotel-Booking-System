<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Room extends Model
{
    protected $table = 'tbl_rooms';

    protected $fillable = [
        'hotel_id',
        'room_type_id',
        'room_number',
        'floor',
        'status',
        'archived',
    ];

    protected function casts(): array
    {
        return [
            'archived' => 'datetime',
        ];
    }

    /**
     * Relasi ke hotel pemilik kamar.
     */
    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class, 'hotel_id');
    }

    /**
     * Relasi ke tipe kamar.
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class, 'room_type_id');
    }

    /**
     * Relasi ke riwayat pemeliharaan kamar.
     */
    public function maintenances(): HasMany
    {
        return $this->hasMany(RoomMaintenance::class, 'room_id');
    }
}
