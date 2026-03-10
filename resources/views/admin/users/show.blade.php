@extends('layouts.app')

@section('title', $user->nama_lengkap)

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">👥 {{ $user->nama_lengkap }}</h2>
        <div class="btn-group">
            <a href="{{ route('users.edit', $user->user_id) }}" class="btn btn-secondary">✏️ Edit</a>
            <a href="{{ route('users.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
        <p><strong>Username:</strong> @{{ $user->username }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Alamat:</strong> {{ $user->alamat ?? 'Tidak ada alamat' }}</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 20px;">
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

    <h3>Album ({{ $user->albums->count() }})</h3>
    @if($user->albums->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Nama Album</th>
                    <th>Tanggal Dibuat</th>
                    <th>Jumlah Foto</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->albums as $album)
                    <tr>
                        <td><strong>{{ $album->nama_album }}</strong></td>
                        <td>{{ \Carbon\Carbon::parse($album->tanggal_dibuat)->format('d/m/Y') }}</td>
                        <td>{{ $album->fotos->count() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 4px; margin-bottom: 20px;">
            <p>📭 Belum ada album</p>
        </div>
    @endif

    <h3>Foto ({{ $user->fotos->count() }})</h3>
    @if($user->fotos->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Judul Foto</th>
                    <th>Album</th>
                    <th>Tanggal Unggah</th>
                </tr>
            </thead>
            <tbody>
                @foreach($user->fotos as $foto)
                    <tr>
                        <td><strong>{{ $foto->judul_foto }}</strong></td>
                        <td>{{ $foto->album->nama_album ?? 'Unknown' }}</td>
                        <td>{{ \Carbon\Carbon::parse($foto->tanggal_unggah)->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 4px;">
            <p>📭 Belum ada foto</p>
        </div>
    @endif
</div>
@endsection
