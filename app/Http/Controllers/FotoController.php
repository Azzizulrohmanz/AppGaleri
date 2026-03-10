<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use App\Models\Album;
use App\Models\UserCustom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    /**
     * Display a listing of fotos.
     */
    public function index()
    {
        $fotos = Foto::with(['album', 'user'])->paginate(10);
        return view('admin.fotos.index', compact('fotos'));
    }

    /**
     * Show the form for creating a new foto.
     */
    public function create()
    {
        $albums = Album::all();
        $users = UserCustom::all();
        return view('admin.fotos.create', compact('albums', 'users'));
    }

    /**
     * Store a newly created foto.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_foto' => 'required|string|max:255',
            'deskripsi_foto' => 'nullable|string',
            'lokasi_file' => 'required|string|max:255',
            'tanggal_unggah' => 'required|date',
            'album_id' => 'required|exists:album,album_id',
            'user_id' => 'required|exists:user,user_id',
        ]);

        Foto::create($validated);

        return redirect()->route('fotos.index')->with('success', 'Foto berhasil ditambahkan');
    }

    /**
     * Display the specified foto.
     */
    public function show(Foto $foto)
    {
        $foto->load(['album', 'user', 'komentars.user', 'likes.user']);
        return view('admin.fotos.show', compact('foto'));
    }

    /**
     * Show the form for editing the specified foto.
     */
    public function edit(Foto $foto)
    {
        $albums = Album::all();
        $users = UserCustom::all();
        return view('admin.fotos.edit', compact('foto', 'albums', 'users'));
    }

    /**
     * Update the specified foto.
     */
    public function update(Request $request, Foto $foto)
    {
        $validated = $request->validate([
            'judul_foto' => 'required|string|max:255',
            'deskripsi_foto' => 'nullable|string',
            'lokasi_file' => 'required|string|max:255',
            'tanggal_unggah' => 'required|date',
            'album_id' => 'required|exists:album,album_id',
            'user_id' => 'required|exists:user,user_id',
        ]);

        $foto->update($validated);

        return redirect()->route('fotos.show', $foto->foto_id)->with('success', 'Foto berhasil diperbarui');
    }

    /**
     * Remove the specified foto.
     */
    public function destroy(Foto $foto)
    {
        $foto->delete();
        return redirect()->route('fotos.index')->with('success', 'Foto berhasil dihapus');
    }

    /**
     * Upload photo from gallery (authenticated users only).
     */
    public function uploadFromGallery(Request $request)
    {
        if (!Session::has('user_id')) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $request->validate([
            'judul_foto' => 'required|string|max:255',
            'deskripsi_foto' => 'nullable|string',
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:52428800', // 50MB
            'album_id' => 'required|exists:album,album_id',
        ]);

        try {
            // Store the uploaded file
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('uploads/fotos', $filename, 'public');

            // Create foto record
            $foto = Foto::create([
                'judul_foto' => $validated['judul_foto'],
                'deskripsi_foto' => $validated['deskripsi_foto'] ?? '',
                'lokasi_file' => $path,
                'tanggal_unggah' => now(),
                'album_id' => $validated['album_id'],
                'user_id' => Session::get('user_id'),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Foto berhasil diunggah',
                'foto' => $foto
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
