@extends('layouts.app')

@section('title', $album->nama_album)

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">📚 {{ $album->nama_album }}</h2>
        <div class="btn-group">
            <a href="{{ route('albums.edit', $album->album_id) }}" class="btn btn-secondary">✏️ Edit</a>
            <a href="{{ route('albums.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
        <p><strong>Pembuat:</strong> {{ $album->user->nama_lengkap ?? 'Unknown' }}</p>
        <p><strong>Tanggal Dibuat:</strong> {{ \Carbon\Carbon::parse($album->tanggal_dibuat)->format('d MMMM Y') }}</p>
        @if($album->deskripsi)
            <p><strong>Deskripsi:</strong> {{ $album->deskripsi }}</p>
        @endif
    </div>

    <h3>Foto dalam Album ({{ $album->fotos->count() }})</h3>
    
    @if($album->fotos->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Judul Foto</th>
                    <th>Pembuat</th>
                    <th>Tanggal Unggah</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($album->fotos as $foto)
                    <tr>
                        <td><strong>{{ $foto->judul_foto }}</strong></td>
                        <td>{{ $foto->user->nama_lengkap ?? 'Unknown' }}</td>
                        <td>{{ \Carbon\Carbon::parse($foto->tanggal_unggah)->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('fotos.show', $foto->foto_id) }}" class="btn" style="padding: 6px 12px; font-size: 0.8em;">👁️</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 40px; background: #f9f9f9; border-radius: 4px;">
            <p>📭 Album ini belum memiliki foto</p>
        </div>
    @endif
</div>
@endsection
