<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AnggotaProfile extends Model
{
    protected $fillable = [
        'user_id',
        'nis_anggota',
        'alamat',
        'no_hp'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}