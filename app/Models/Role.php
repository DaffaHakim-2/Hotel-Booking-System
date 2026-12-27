<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan model.
     */
    protected $table = 'tbl_roles';

    /**
     * Kolom yang dapat diisi secara mass assignment.
     */
    protected $fillable = [
        'role_name',
        'description',
    ];

    /**
     * Relasi: satu role dapat dimiliki banyak pengguna.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }
}
