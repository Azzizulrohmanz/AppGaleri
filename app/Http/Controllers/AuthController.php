<?php

namespace App\Http\Controllers;

use App\Models\UserCustom;
use App\Models\Album;
use App\Models\Foto;
use App\Models\KomentarFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string', // email atau username
            'password' => 'required|string|min:6',
        ]);

        // Cari user berdasarkan email atau username
        $user = UserCustom::where('email', $credentials['login'])
                          ->orWhere('username', $credentials['login'])
                          ->first();

        // Verifikasi password
        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'login' => 'Email/Username atau password salah',
            ])->withInput($request->only('login'));
        }

        // Set session
        Session::put('user_id', $user->user_id);
        Session::put('username', $user->username);
        Session::put('nama_lengkap', $user->nama_lengkap);

        return redirect()->route('gallery.index')->with('success', 'Selamat datang ' . $user->nama_lengkap);
    }

    /**
     * Show the register form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:user|max:255',
            'email' => 'required|email|unique:user|max:255',
            'password' => 'required|string|min:8|confirmed',
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'nullable|string',
        ], [
            'username.unique' => 'Username sudah digunakan',
            'email.unique' => 'Email sudah terdaftar',
            'password.confirmed' => 'Konfirmasi password tidak cocok',
        ]);

        try {
            $user = UserCustom::create([
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'nama_lengkap' => $validated['nama_lengkap'],
                'alamat' => $validated['alamat'] ?? '',
            ]);

            // Set session setelah register
            Session::put('user_id', $user->user_id);
            Session::put('username', $user->username);
            Session::put('nama_lengkap', $user->nama_lengkap);

            return redirect()->route('gallery.index')->with('success', 'Registrasi berhasil! Selamat datang ' . $user->nama_lengkap);
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat registrasi: ' . $e->getMessage());
        }
    }

    /**
     * Handle logout.
     */
    public function logout()
    {
        Session::flush();
        return redirect()->route('gallery.index')->with('success', 'Anda telah logout');
    }

    /**
     * Show user profile.
     */
    public function profile()
    {
        if (!Session::has('user_id')) {
            return redirect()->route('auth.showLogin');
        }

        $user = UserCustom::with(['albums', 'fotos', 'komentars'])->find(Session::get('user_id'));

        if (!$user) {
            Session::flush();
            return redirect()->route('auth.showLogin');
        }

        return view('auth.profile', compact('user'));
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        if (!Session::has('user_id')) {
            return redirect()->route('auth.showLogin');
        }

        $user = UserCustom::findOrFail(Session::get('user_id'));

        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:user,username,' . $user->user_id . ',user_id',
            'email' => 'required|email|max:255|unique:user,email,' . $user->user_id . ',user_id',
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        // Update session
        Session::put('username', $user->username);
        Session::put('nama_lengkap', $user->nama_lengkap);

        return back()->with('success', 'Profil berhasil diperbarui');
    }

}
