<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KomentarFoto extends Model
{
    use HasFactory;

    protected $table = 'komentarfoto';
    protected $primaryKey = 'komentar_id';
    public $timestamps = true;

    protected $fillable = [
        'isi_komentar',
        'tanggal_komentar',
        'foto_id',
        'user_id',
    ];

    public function foto()
    {
        return $this->belongsTo(Foto::class, 'foto_id', 'foto_id');
    }

    public function user()
    {
        return $this->belongsTo(UserCustom::class, 'user_id', 'user_id');
    }
}
