@extends('layouts.app')

@section('title', 'Kelola Foto')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">📷 Kelola Foto</h2>
        <a href="{{ route('fotos.create') }}" class="btn btn-success">+ Tambah Foto</a>
    </div>

    @if($fotos->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Album</th>
                    <th>Pembuat</th>
                    <th>Tanggal</th>
                    <th>Komentar</th>
                    <th>Like</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($fotos as $foto)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $foto->judul_foto }}</strong></td>
                        <td>{{ $foto->album->nama_album ?? 'Unknown' }}</td>
                        <td>{{ $foto->user->nama_lengkap ?? 'Unknown' }}</td>
                        <td>{{ \Carbon\Carbon::parse($foto->tanggal_unggah)->format('d/m/Y') }}</td>
                        <td><span style="background: #e9ecef; padding: 5px 10px; border-radius: 20px;">{{ $foto->komentars->count() }}</span></td>
                        <td><span style="background: #e9ecef; padding: 5px 10px; border-radius: 20px;">{{ $foto->likes->count() }}</span></td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('fotos.show', $foto->foto_id) }}" class="btn" style="padding: 6px 12px; font-size: 0.8em;">👁️</a>
                                <a href="{{ route('fotos.edit', $foto->foto_id) }}" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8em;">✏️</a>
                                <form method="POST" action="{{ route('fotos.destroy', $foto->foto_id) }}" style="display: inline;" onsubmit="return confirm('Yakin hapus?');">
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
            {{ $fotos->links() }}
        </div>
    @else
        <div style="text-align: center; padding: 40px;">
            <p>📭 Belum ada foto</p>
            <a href="{{ route('fotos.create') }}" class="btn" style="margin-top: 15px;">Upload Foto Pertama</a>
        </div>
    @endif
</div>
@endsection
