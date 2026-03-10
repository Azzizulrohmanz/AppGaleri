<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Album extends Model
{
    use HasFactory;

    protected $table = 'album';
    protected $primaryKey = 'album_id';
    public $timestamps = true;

    protected $fillable = [
        'nama_album',
        'deskripsi',
        'tanggal_dibuat',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(UserCustom::class, 'user_id', 'user_id');
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'album_id', 'album_id');
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'album_id';
    }
}
