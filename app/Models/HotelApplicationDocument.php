<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelApplicationDocument extends Model
{
    use HasFactory;

    protected $table = 'tbl_hotel_application_documents';

    protected $fillable = [
        'application_id',
        'document_type',
        'original_filename',
        'document_path',
        'uploaded_at',
        'archived',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
            'archived' => 'datetime',
        ];
    }

    // Pengajuan hotel pemilik dokumen ini.
    public function application(): BelongsTo
    {
        return $this->belongsTo(
            HotelApplication::class,
            'application_id'
        );
    }
}
