@extends('layouts.app')

@section('title', 'Kelola Album')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">📚 Kelola Album</h2>
        <a href="{{ route('albums.create') }}" class="btn btn-success">+ Tambah Album</a>
    </div>

    @if($albums->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Album</th>
                    <th>Pembuat</th>
                    <th>Tanggal Dibuat</th>
                    <th>Jumlah Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($albums as $album)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $album->nama_album }}</strong></td>
                        <td>{{ $album->user->nama_lengkap ?? 'Unknown' }}</td>
                        <td>{{ \Carbon\Carbon::parse($album->tanggal_dibuat)->format('d/m/Y') }}</td>
                        <td><span style="background: #e9ecef; padding: 5px 10px; border-radius: 20px;">{{ $album->fotos->count() }}</span></td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('albums.show', $album->album_id) }}" class="btn" style="padding: 6px 12px; font-size: 0.8em;">👁️</a>
                                <a href="{{ route('albums.edit', $album->album_id) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8em;">✏️</a>
                                <form method="POST" action="{{ route('albums.destroy', $album->album_id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 6px 12px; font-size: 0.8em;">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $albums->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 40px;">
            <p>📭 Belum ada album</p>
            <a href="{{ route('albums.create') }}" class="btn" style="margin-top: 15px;">Buat Album Pertama</a>
        </div>
    @endif
</div>
@endsection
