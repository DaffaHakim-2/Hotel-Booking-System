<?php

namespace App\Models;
use App\Models\Hotel;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HotelApplication extends Model
{
    use HasFactory;

    protected $table = 'tbl_hotel_applications';

    protected $fillable = [
        'applicant_id',
        'hotel_name',
        'description',
        'address',
        'city',
        'province',
        'postal_code',
        'country',
        'phone',
        'email',
        'status',
        'revision_notes',
        'rejection_reason',
        'reviewed_by',
        'reviewed_at',
        'archived',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'archived' => 'datetime',
        ];
    }
    /**
     * Data hotel yang dihasilkan dari pengajuan ini.
     */
    public function hotel()
    {
        return $this->hasOne(Hotel::class);
}
    // Customer yang mengajukan pendaftaran hotel.
    public function applicant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'applicant_id');
    }

    // Super Admin yang memeriksa pengajuan.
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // Dokumen persyaratan pengajuan hotel.
    public function documents(): HasMany
    {
        return $this->hasMany(
            HotelApplicationDocument::class,
            'application_id'
        );
    }
}
