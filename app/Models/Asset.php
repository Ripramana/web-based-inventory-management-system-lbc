<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    use HasFactory;

    // Aset pakai Custom ID (BRG-001)
    public $incrementing = false;
    protected $keyType = 'string';
    protected $primaryKey = 'id';

    protected $guarded = [];

    // Relasi ke Kategori
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    // Relasi ke satuan
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    //Relasi ke tabel aset masuk
    public function incomings()
    {
        return $this->hasMany(AssetIncoming::class, 'asset_id', 'id');
    }

    //Relasi ke tabel aset keluar
    public function outgoings()
    {
        return $this->hasMany(AssetOutgoing::class, 'asset_id', 'id');
    }
}