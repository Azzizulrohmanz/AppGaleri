@extends('layouts.app')

@section('title', 'Edit Album')

@section('content')
<div style="max-width: 600px;">
    <div class="card">
        <div class="card-title">📚 Edit Album</div>

        <form method="POST" action="{{ route('albums.update', $album->album_id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_album">Nama Album</label>
                <input type="text" id="nama_album" name="nama_album" value="{{ old('nama_album', $album->nama_album) }}" required>
                @error('nama_album')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $album->deskripsi) }}</textarea>
                @error('deskripsi')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_dibuat">Tanggal Dibuat</label>
                <input type="date" id="tanggal_dibuat" name="tanggal_dibuat" value="{{ old('tanggal_dibuat', $album->tanggal_dibuat) }}" required>
                @error('tanggal_dibuat')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="user_id">Pembuat</label>
                <select id="user_id" name="user_id" required>
                    @foreach($users as $user)
                        <option value="{{ $user->user_id }}" {{ old('user_id', $album->user_id) == $user->user_id ? 'selected' : '' }}>
                            {{ $user->nama_lengkap }} (@{{ $user->username }})
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
                <a href="{{ route('albums.show', $album->album_id) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
