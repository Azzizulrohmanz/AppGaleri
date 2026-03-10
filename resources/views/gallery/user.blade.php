<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil {{ $user->nama_lengkap }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        .banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            text-align: center;
        }
        .banner .avatar {
            font-size: 5em;
            margin-bottom: 15px;
        }
        .banner h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        .banner-info {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        .info-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            border-radius: 5px;
        }
        .info-number {
            font-size: 2em;
            font-weight: bold;
        }
        .info-label {
            font-size: 0.9em;
            opacity: 0.9;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 10px 0;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #545b62;
        }
        .section-title {
            font-size: 1.5em;
            font-weight: bold;
            color: #333;
            margin-top: 30px;
            margin-bottom: 15px;
            border-bottom: 3px solid #007bff;
            padding-bottom: 10px;
        }
        .detail-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .detail-label {
            font-weight: bold;
            color: #666;
            margin-bottom: 5px;
        }
        .detail-value {
            color: #333;
            font-size: 1.1em;
        }
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #12c2e9 0%, #c471ed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4em;
        }
        .card-content {
            padding: 15px;
        }
        .card-title {
            font-size: 1.1em;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }
        .card-text {
            color: #666;
            font-size: 0.95em;
            margin-bottom: 10px;
            line-height: 1.5;
        }
        .card-meta {
            font-size: 0.85em;
            color: #999;
            margin-bottom: 10px;
        }
        .empty-message {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.1em;
            background: white;
            border-radius: 8px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('gallery.index') }}" class="btn btn-secondary back-link">← Kembali ke Galeri</a>

        <div class="banner">
            <div class="avatar">👤</div>
            <h1>{{ $user->nama_lengkap }}</h1>
            <p style="font-size: 1.1em; margin-top: 10px;">@{{ $user->username }}</p>
            <div class="banner-info">
                <div class="info-box">
                    <div class="info-number">{{ $user->fotos->count() }}</div>
                    <div class="info-label">📷 Foto</div>
                </div>
                <div class="info-box">
                    <div class="info-number">{{ $user->albums->count() }}</div>
                    <div class="info-label">📚 Album</div>
                </div>
                <div class="info-box">
                    <div class="info-number">{{ $user->komentars->count() }}</div>
                    <div class="info-label">💬 Komentar</div>
                </div>
            </div>
        </div>

        <!-- User Info -->
        <div class="section-title">👤 Informasi Profil</div>
        <div class="grid-2">
            <div class="detail-box">
                <div class="detail-label">📧 Email</div>
                <div class="detail-value">{{ $user->email }}</div>
            </div>
            <div class="detail-box">
                <div class="detail-label">👤 Username</div>
                <div class="detail-value">{{ $user->username }}</div>
            </div>
            <div class="detail-box" style="grid-column: 1 / -1;">
                <div class="detail-label">📍 Alamat</div>
                <div class="detail-value">{{ $user->alamat ?? 'Tidak ada alamat' }}</div>
            </div>
        </div>

        <!-- Album Section -->
        <div class="section-title">📚 Album Saya ({{ $user->albums->count() }})</div>
        @if($user->albums->count() > 0)
            <div class="card-grid">
                @foreach($user->albums as $album)
                    <div class="card">
                        <div class="card-image">📖</div>
                        <div class="card-content">
                            <div class="card-title">{{ $album->nama_album }}</div>
                            <div class="card-text">
                                {{ Str::limit($album->deskripsi ?? 'Tidak ada deskripsi', 80) }}
                            </div>
                            <div class="card-meta">
                                📅 {{ \Carbon\Carbon::parse($album->tanggal_dibuat)->format('d/m/Y') }}<br>
                                📷 {{ $album->fotos->count() }} Foto
                            </div>
                            <a href="{{ route('gallery.album', $album->album_id) }}" class="btn" style="display: block; text-align: center; width: 100%;">Lihat Album</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-message">📭 Belum ada album</div>
        @endif

        <!-- Fotos Section -->
        <div class="section-title">📷 Foto Saya ({{ $user->fotos->count() }})</div>
        @if($user->fotos->count() > 0)
            <div class="card-grid">
                @foreach($user->fotos as $foto)
                    <div class="card">
                        <div class="card-image">🖼️</div>
                        <div class="card-content">
                            <div class="card-title">{{ $foto->judul_foto }}</div>
                            <div class="card-text">
                                {{ Str::limit($foto->deskripsi_foto ?? 'Tidak ada deskripsi', 80) }}
                            </div>
                            <div class="card-meta">
                                Album: <strong>{{ $foto->album->nama_album ?? 'Unknown' }}</strong><br>
                                📅 {{ \Carbon\Carbon::parse($foto->tanggal_unggah)->format('d/m/Y') }}<br>
                                ❤️ {{ $foto->likes->count() }} | 💬 {{ $foto->komentars->count() }}
                            </div>
                            <a href="{{ route('gallery.foto', $foto->foto_id) }}" class="btn" style="display: block; text-align: center; width: 100%;">Lihat Foto</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-message">📭 Belum ada foto</div>
        @endif
    </div>
</body>
</html>
