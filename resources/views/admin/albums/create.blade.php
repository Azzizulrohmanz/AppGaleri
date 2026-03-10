@extends('layouts.app')

@section('title', 'Tambah Album')

@section('content')
<div style="max-width: 600px;">
    <div class="card">
        <div class="card-title">📚 Tambah Album Baru</div>

        <form method="POST" action="{{ route('albums.store') }}">
            @csrf

            <div class="form-group">
                <label for="nama_album">Nama Album</label>
                <input type="text" id="nama_album" name="nama_album" value="{{ old('nama_album') }}" required>
                @error('nama_album')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_dibuat">Tanggal Dibuat</label>
                <input type="date" id="tanggal_dibuat" name="tanggal_dibuat" value="{{ old('tanggal_dibuat', date('Y-m-d')) }}" required>
                @error('tanggal_dibuat')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="user_id">Pembuat</label>
                <select id="user_id" name="user_id" required>
                    <option value="">-- Pilih User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->user_id }}" {{ old('user_id') == $user->user_id ? 'selected' : '' }}>
                            {{ $user->nama_lengkap }} (@{{ $user->username }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-success">💾 Simpan</button>
                <a href="{{ route('albums.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
