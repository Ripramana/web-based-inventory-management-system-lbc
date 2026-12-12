<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetHistory extends Model
{
    use HasFactory;

    protected $guarded = [];

    //Fitur Casting: Otomatis konversi JSON ke Array PHP
    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array',
    ];

    //Relasi ke data User yang melakukan perubahan
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
