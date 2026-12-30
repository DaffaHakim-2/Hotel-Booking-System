<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RoomMaintenance extends Model
{
    protected $table = 'tbl_room_maintenances';

    protected $fillable = [
        'room_id',
        'start_date',
        'end_date',
        'description',
        'archived',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'archived' => 'datetime',
        ];
    }

    /**
     * Relasi ke kamar fisik yang dipelihara.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class, 'room_id');
    }
}
