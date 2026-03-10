<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Foto;
use App\Models\UserCustom;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $users = UserCustom::with(['albums', 'fotos'])->get();
        $albums = Album::with(['fotos', 'user'])->get();
        $fotos = Foto::with(['album', 'user', 'komentars', 'likes'])->get();
        
        return view('gallery.index', compact('users', 'albums', 'fotos'));
    }

    public function album($album_id)
    {
        $album = Album::with(['fotos.komentars.user', 'fotos.likes', 'user'])->find($album_id);
        
        if (!$album) {
            abort(404, 'Album tidak ditemukan');
        }
        
        return view('gallery.album', compact('album'));
    }

    public function foto($foto_id)
    {
        $foto = Foto::with(['album', 'user', 'komentars.user', 'likes.user'])->find($foto_id);
        
        if (!$foto) {
            abort(404, 'Foto tidak ditemukan');
        }
        
        return view('gallery.foto', compact('foto'));
    }

    public function user($user_id)
    {
        $user = UserCustom::with(['albums.fotos', 'fotos', 'komentars', 'likes'])->find($user_id);
        
        if (!$user) {
            abort(404, 'User tidak ditemukan');
        }
        
        return view('gallery.user', compact('user'));
    }
}
