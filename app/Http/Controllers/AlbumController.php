<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\UserCustom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AlbumController extends Controller
{
    /**
     * Display a listing of albums.
     */
    public function index()
    {
        $albums = Album::with('user')->paginate(10);
        return view('admin.albums.index', compact('albums'));
    }

    /**
     * Show the form for creating a new album.
     */
    public function create()
    {
        $users = UserCustom::all();
        return view('admin.albums.create', compact('users'));
    }

    /**
     * Store a newly created album.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_album' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_dibuat' => 'required|date',
            'user_id' => 'required|exists:user,user_id',
        ]);

        Album::create($validated);

        return redirect()->route('albums.index')->with('success', 'Album berhasil ditambahkan');
    }

    /**
     * Display the specified album.
     */
    public function show(Album $album)
    {
        $album->load(['fotos', 'user']);
        return view('admin.albums.show', compact('album'));
    }

    /**
     * Show the form for editing the specified album.
     */
    public function edit(Album $album)
    {
        $users = UserCustom::all();
        return view('admin.albums.edit', compact('album', 'users'));
    }

    /**
     * Update the specified album.
     */
    public function update(Request $request, Album $album)
    {
        $validated = $request->validate([
            'nama_album' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'tanggal_dibuat' => 'required|date',
            'user_id' => 'required|exists:user,user_id',
        ]);

        $album->update($validated);

        return redirect()->route('albums.show', $album->album_id)->with('success', 'Album berhasil diperbarui');
    }

    /**
     * Remove the specified album.
     */
    public function destroy(Album $album)
    {
        $album->delete();
        return redirect()->route('albums.index')->with('success', 'Album berhasil dihapus');
    }

    /**
     * Create album from gallery (authenticated users only).
     */
    public function createFromGallery(Request $request)
    {
        if (!Session::has('user_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'nama_album' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:1000',
        ]);

        try {
            $album = Album::create([
                'nama_album' => $validated['nama_album'],
                'deskripsi' => $validated['deskripsi'] ?? '',
                'tanggal_dibuat' => now(),
                'user_id' => Session::get('user_id'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Album berhasil dibuat',
                'album' => $album
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
