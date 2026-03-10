<?php

namespace App\Http\Controllers;

use App\Models\UserCustom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     */
    public function index()
    {
        $users = UserCustom::withCount(['albums', 'fotos', 'komentars', 'likes'])->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|unique:user|max:255',
            'email' => 'required|email|unique:user|max:255',
            'password' => 'required|string|min:8|confirmed',
            'nama_lengkap' => 'required|string|max:255',
            'alamat' => 'nullable|string',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        UserCustom::create($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan');
    }

    /**
     * Display the specified user.
     */
    public function show(UserCustom $user)
    {
        $user->load(['albums', 'fotos', 'komentars', 'likes']);
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit(UserCustom $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified user.
     */
    public function update(Request $request, UserCustom $user)
    {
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

        return redirect()->route('users.show', $user->user_id)->with('success', 'User berhasil diperbarui');
    }

    /**
     * Remove the specified user.
     */
    public function destroy(UserCustom $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }
}
