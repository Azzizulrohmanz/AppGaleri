<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'foto';
    protected $primaryKey = 'foto_id';
    public $timestamps = true;

    protected $fillable = [
        'judul_foto',
        'deskripsi_foto',
        'lokasi_file',
        'tanggal_unggah',
        'album_id',
        'user_id',
    ];

    public function album()
    {
        return $this->belongsTo(Album::class, 'album_id', 'album_id');
    }

    public function user()
    {
        return $this->belongsTo(UserCustom::class, 'user_id', 'user_id');
    }

    public function komentars()
    {
        return $this->hasMany(KomentarFoto::class, 'foto_id', 'foto_id');
    }

    public function likes()
    {
        return $this->hasMany(LikeFoto::class, 'foto_id', 'foto_id');
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'foto_id';
    }
}
