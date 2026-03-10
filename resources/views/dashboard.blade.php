@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h1 style="margin: 0; color: #333;">📊 Dashboard</h1>
        <div class="btn-group">
            <a href="{{ route('gallery.public') }}" class="btn btn-secondary">👁️ Lihat Galeri</a>
            <a href="{{ route('auth.profile') }}" class="btn btn-secondary">👤 Profil Saya</a>
            <form method="POST" action="{{ route('auth.logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-danger">🚪 Logout</button>
            </form>
        </div>
    </div>

    <h2 style="color: #666; margin-bottom: 20px;">Selamat datang, <strong>{{ $user->nama_lengkap }}</strong>!</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="stat-box">
            <div class="stat-number">{{ $totalUsers }}</div>
            <div class="stat-label">👥 Total User</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $totalAlbums }}</div>
            <div class="stat-label">📚 Total Album</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $totalFotos }}</div>
            <div class="stat-label">📷 Total Foto</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $totalKomentar }}</div>
            <div class="stat-label">💬 Total Komentar</div>
        </div>
    </div>

    <h2 style="color: #333; margin-bottom: 20px; border-bottom: 2px solid #007bff; padding-bottom: 10px;">Menu Admin</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px;">
        <div style="background: white; border: 1px solid #ddd; border-radius: 4px; padding: 20px; text-align: center;">
            <div style="font-size: 2.5em; margin-bottom: 10px;">📚</div>
            <h3 style="margin: 10px 0; color: #333;">Kelola Album</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px;">
                <a href="{{ route('albums.index') }}" class="btn" style="padding: 8px; font-size: 0.9em;">📋 Lihat Semua</a>
                <a href="{{ route('albums.create') }}" class="btn btn-success" style="padding: 8px; font-size: 0.9em;">➕ Tambah</a>
            </div>
        </div>

        <div style="background: white; border: 1px solid #ddd; border-radius: 4px; padding: 20px; text-align: center;">
            <div style="font-size: 2.5em; margin-bottom: 10px;">📷</div>
            <h3 style="margin: 10px 0; color: #333;">Kelola Foto</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px;">
                <a href="{{ route('fotos.index') }}" class="btn" style="padding: 8px; font-size: 0.9em;">📋 Lihat Semua</a>
                <a href="{{ route('fotos.create') }}" class="btn btn-success" style="padding: 8px; font-size: 0.9em;">➕ Tambah</a>
            </div>
        </div>

        <div style="background: white; border: 1px solid #ddd; border-radius: 4px; padding: 20px; text-align: center;">
            <div style="font-size: 2.5em; margin-bottom: 10px;">👥</div>
            <h3 style="margin: 10px 0; color: #333;">Kelola User</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 15px;">
                <a href="{{ route('users.index') }}" class="btn" style="padding: 8px; font-size: 0.9em;">📋 Lihat Semua</a>
                <a href="{{ route('users.create') }}" class="btn btn-success" style="padding: 8px; font-size: 0.9em;">➕ Tambah</a>
            </div>
        </div>
    </div>

    <hr style="margin: 30px 0;">

    <h2 style="color: #333; margin-bottom: 20px; border-bottom: 2px solid #007bff; padding-bottom: 10px;">Aktivitas Anda</h2>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
        <div class="stat-box">
            <div class="stat-number">{{ $user->albums->count() }}</div>
            <div class="stat-label">📚 Album Anda</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $user->fotos->count() }}</div>
            <div class="stat-label">📷 Foto Anda</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $user->komentars->count() }}</div>
            <div class="stat-label">💬 Komentar Anda</div>
        </div>
        <div class="stat-box">
            <div class="stat-number">{{ $user->likes->count() }}</div>
            <div class="stat-label">❤️ Like Anda</div>
        </div>
    </div>
</div>
@endsection
