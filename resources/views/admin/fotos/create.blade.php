@extends('layouts.app')

@section('title', 'Tambah Foto')

@section('content')
<div style="max-width: 600px;">
    <div class="card">
        <div class="card-title">📷 Tambah Foto Baru</div>

        <form method="POST" action="{{ route('fotos.store') }}">
            @csrf

            <div class="form-group">
                <label for="judul_foto">Judul Foto</label>
                <input type="text" id="judul_foto" name="judul_foto" value="{{ old('judul_foto') }}" required>
                @error('judul_foto')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi_foto">Deskripsi</label>
                <textarea id="deskripsi_foto" name="deskripsi_foto">{{ old('deskripsi_foto') }}</textarea>
                @error('deskripsi_foto')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="lokasi_file">Lokasi File</label>
                <input type="text" id="lokasi_file" name="lokasi_file" value="{{ old('lokasi_file') }}" placeholder="Contoh: storage/fotos/photo.jpg" required>
                @error('lokasi_file')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_unggah">Tanggal Unggah</label>
                <input type="date" id="tanggal_unggah" name="tanggal_unggah" value="{{ old('tanggal_unggah', date('Y-m-d')) }}" required>
                @error('tanggal_unggah')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="album_id">Album</label>
                <select id="album_id" name="album_id" required>
                    <option value="">-- Pilih Album --</option>
                    @foreach($albums as $album)
                        <option value="{{ $album->album_id }}" {{ old('album_id') == $album->album_id ? 'selected' : '' }}>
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
                <a href="{{ route('fotos.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
