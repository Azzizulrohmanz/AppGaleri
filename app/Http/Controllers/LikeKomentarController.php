<?php

namespace App\Http\Controllers;

use App\Models\LikeFoto;
use App\Models\KomentarFoto;
use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LikeKomentarController extends Controller
{
    /**
     * Toggle like on a photo (authenticated users only).
     */
    public function toggleLike(Request $request, $foto_id)
    {
        if (!Session::has('user_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user_id = Session::get('user_id');

        // Check if like already exists
        $like = LikeFoto::where('foto_id', $foto_id)
                       ->where('user_id', $user_id)
                       ->first();

        try {
            if ($like) {
                // Unlike if already liked
                $like->delete();
                return response()->json([
                    'success' => true,
                    'message' => 'Like berhasil dihapus',
                    'liked' => false
                ]);
            } else {
                // Like if not already liked
                LikeFoto::create([
                    'foto_id' => $foto_id,
                    'user_id' => $user_id,
                    'tanggal_like' => now(),
                ]);
                return response()->json([
                    'success' => true,
                    'message' => 'Foto berhasil disukai',
                    'liked' => true
                ]);
            }
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Add comment to a photo (authenticated users only).
     */
    public function addComment(Request $request, $foto_id)
    {
        if (!Session::has('user_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'isi_komentar' => 'required|string|max:500',
        ]);

        try {
            $komentar = KomentarFoto::create([
                'isi_komentar' => $validated['isi_komentar'],
                'tanggal_komentar' => now(),
                'foto_id' => $foto_id,
                'user_id' => Session::get('user_id'),
            ]);

            // Load the relationship to get user info
            $komentar->load('user');

            return response()->json([
                'success' => true,
                'message' => 'Komentar berhasil ditambahkan',
                'komentar' => $komentar
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all comments for a photo.
     */
    public function getComments($foto_id)
    {
        try {
            $komentars = KomentarFoto::with('user')
                                     ->where('foto_id', $foto_id)
                                     ->orderBy('tanggal_komentar', 'desc')
                                     ->get();

            return response()->json([
                'success' => true,
                'komentars' => $komentars
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if user liked a photo.
     */
    public function checkUserLike($foto_id)
    {
        if (!Session::has('user_id')) {
            return response()->json(['liked' => false]);
        }

        $liked = LikeFoto::where('foto_id', $foto_id)
                        ->where('user_id', Session::get('user_id'))
                        ->exists();

        return response()->json(['liked' => $liked]);
    }
}
