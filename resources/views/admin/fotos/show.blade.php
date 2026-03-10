@extends('layouts.app')

@section('title', $foto->judul_foto)

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h2 style="margin: 0;">📷 {{ $foto->judul_foto }}</h2>
        <div class="btn-group">
            <a href="{{ route('fotos.edit', $foto->foto_id) }}" class="btn btn-secondary">✏️ Edit</a>
            <a href="{{ route('fotos.index') }}" class="btn btn-secondary">← Kembali</a>
        </div>
    </div>

    <div style="background: #f9f9f9; padding: 15px; border-radius: 4px; margin-bottom: 20px;">
        <p><strong>Album:</strong> {{ $foto->album->nama_album ?? 'Unknown' }}</p>
        <p><strong>Pembuat:</strong> {{ $foto->user->nama_lengkap ?? 'Unknown' }}</p>
        <p><strong>Tanggal Unggah:</strong> {{ \Carbon\Carbon::parse($foto->tanggal_unggah)->format('d MMMM Y') }}</p>
        <p><strong>Lokasi File:</strong> {{ $foto->lokasi_file }}</p>
        @if($foto->deskripsi_foto)
            <p><strong>Deskripsi:</strong><br>{{ $foto->deskripsi_foto }}</p>
        @endif
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div class="stat-box" style="flex: 1;">
            <div class="stat-number">{{ $foto->komentars->count() }}</div>
            <div class="stat-label">Komentar</div>
        </div>
        <div class="stat-box" style="flex: 1;">
            <div class="stat-number">{{ $foto->likes->count() }}</div>
            <div class="stat-label">Like</div>
        </div>
    </div>

    <h3>Komentar ({{ $foto->komentars->count() }})</h3>

    @if($foto->komentars->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Pembuat Komentar</th>
                    <th>Isi Komentar</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($foto->komentars as $komentar)
                    <tr>
                        <td>{{ $komentar->user->nama_lengkap ?? 'Unknown' }}</td>
                        <td>{{ $komentar->isi_komentar }}</td>
                        <td>{{ \Carbon\Carbon::parse($komentar->tanggal_komentar)->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div style="text-align: center; padding: 20px; background: #f9f9f9; border-radius: 4px;">
            <p>📭 Belum ada komentar</p>
        </div>
    @endif
</div>
@endsection
