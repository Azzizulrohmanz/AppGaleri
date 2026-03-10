@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="card">
    <div class="card-title">👤 Profil Saya</div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div class="stat-box">
            <div class="stat-number">{{ $user->albums->count() }}</div>
            <div class="stat-label">Album</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $user->fotos->count() }}</div>
            <div class="stat-label">Foto</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $user->komentars->count() }}</div>
            <div class="stat-label">Komentar</div>
        </div>
    </div>

    <form method="POST" action="{{ route('auth.updateProfile') }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}" required>
            @error('username')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required>
            @error('nama_lengkap')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat">{{ old('alamat', $user->alamat) }}</textarea>
            @error('alamat')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <hr style="margin: 20px 0;">

        <div class="form-group">
            <label for="password">Password Baru (Kosongkan jika tidak ingin mengubah)</label>
            <input type="password" id="password" name="password">
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation">
            @error('password_confirmation')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
            <a href="{{ route('gallery.user', $user->user_id) }}" class="btn btn-secondary">👁️ Lihat Profil Publik</a>
        </div>
    </form>
</div>
@endsection
