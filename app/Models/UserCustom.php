<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserCustom extends Model
{
    use HasFactory;

    protected $table = 'user';
    protected $primaryKey = 'user_id';
    public $timestamps = true;

    protected $fillable = [
        'username',
        'email',
        'password',
        'nama_lengkap',
        'alamat',
    ];

    public function albums()
    {
        return $this->hasMany(Album::class, 'user_id', 'user_id');
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class, 'user_id', 'user_id');
    }

    public function komentars()
    {
        return $this->hasMany(KomentarFoto::class, 'user_id', 'user_id');
    }

    public function likes()
    {
        return $this->hasMany(LikeFoto::class, 'user_id', 'user_id');
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'user_id';
    }
}
