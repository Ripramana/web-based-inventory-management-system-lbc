<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Procurement extends Model
{
    use HasFactory;

    // Kita pakai jalan pintas guarded kosong seperti di tabel lo yang lain
    protected $guarded = [];

    // Relasi ke tabel users (Siapa yang bikin request ini)
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function supplier(){
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }
}