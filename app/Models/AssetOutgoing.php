<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class AssetOutgoing extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'asset_out_goings';

    protected $guarded = [];

    //Relasi ke tabel asset.
    public function asset(){ 
        return $this->belongsTo(Asset::class, 'asset_id', 'id');
    }

    //Relasi ke tabel location.
    public function location(){
        return $this->belongsTo(Location::class, 'location_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
