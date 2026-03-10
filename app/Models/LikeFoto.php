<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LikeFoto extends Model
{
    use HasFactory;

    protected $table = 'likefoto';
    protected $primaryKey = 'like_id';
    public $timestamps = true;

    protected $fillable = [
        'foto_id',
        'user_id',
        'tanggal_like',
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
