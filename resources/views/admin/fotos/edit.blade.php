@extends('layouts.app')

@section('title', 'Edit Foto')

@section('content')
<div style="max-width: 600px;">
    <div class="card">
        <div class="card-title">📷 Edit Foto</div>

        <form method="POST" action="{{ route('fotos.update', $foto->foto_id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="judul_foto">Judul Foto</label>
                <input type="text" id="judul_foto" name="judul_foto" value="{{ old('judul_foto', $foto->judul_foto) }}" required>
                @error('judul_foto')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi_foto">Deskripsi</label>
                <textarea id="deskripsi_foto" name="deskripsi_foto">{{ old('deskripsi_foto', $foto->deskripsi_foto) }}</textarea>
                @error('deskripsi_foto')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="lokasi_file">Lokasi File</label>
                <input type="text" id="lokasi_file" name="lokasi_file" value="{{ old('lokasi_file', $foto->lokasi_file) }}" required>
                @error('lokasi_file')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_unggah">Tanggal Unggah</label>
                <input type="date" id="tanggal_unggah" name="tanggal_unggah" value="{{ old('tanggal_unggah', $foto->tanggal_unggah) }}" required>
                @error('tanggal_unggah')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="album_id">Album</label>
                <select id="album_id" name="album_id" required>
                    @foreach($albums as $album)
                        <option value="{{ $album->album_id }}" {{ old('album_id', $foto->album_id) == $album->album_id ? 'selected' : '' }}>
                            {{ $album->nama_album }}
                        </option>
                    @endforeach
                </select>
                @error('album_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="user_id">Pembuat</label>
                <select id="user_id" name="user_id" required>
                    @foreach($users as $user)
                        <option value="{{ $user->user_id }}" {{ old('user_id', $foto->user_id) == $user->user_id ? 'selected' : '' }}>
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
                <a href="{{ route('fotos.show', $foto->foto_id) }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
