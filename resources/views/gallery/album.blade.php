<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $album->nama_album }} - Album</title>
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
        .banner h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        .banner p {
            font-size: 1.1em;
            margin: 5px 0;
        }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 15px;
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
        .info {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .info h3 {
            margin-bottom: 10px;
            color: #333;
        }
        .info p {
            color: #666;
            line-height: 1.6;
            margin: 5px 0;
        }
        .fotos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        .foto-card {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        .foto-card:hover {
            transform: translateY(-5px);
        }
        .foto-image {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, #12c2e9 0%, #c471ed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4em;
            overflow: hidden;
            position: relative;
        }

        .foto-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .foto-content {
            padding: 15px;
        }
        .foto-title {
            font-size: 1.1em;
            font-weight: bold;
            color: #333;
            margin-bottom: 8px;
        }
        .foto-desc {
            color: #666;
            font-size: 0.9em;
            margin-bottom: 10px;
        }
        .foto-meta {
            font-size: 0.85em;
            color: #999;
            margin-bottom: 10px;
        }
        .foto-stats {
            display: flex;
            gap: 10px;
            font-size: 0.85em;
            margin-bottom: 10px;
        }
        .stat-item {
            padding: 4px 8px;
            background-color: #f0f0f0;
            border-radius: 3px;
        }
        .empty-message {
            text-align: center;
            padding: 40px;
            color: #666;
            font-size: 1.1em;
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
            <h1>📚 {{ $album->nama_album }}</h1>
            <p>Album dari <strong>{{ $album->user->nama_lengkap ?? 'Unknown' }}</strong></p>
            <p>Dibuat pada {{ \Carbon\Carbon::parse($album->tanggal_dibuat)->format('d MMMM Y', 'id') }}</p>
        </div>

        <div class="info">
            <h3>📝 Deskripsi</h3>
            <p>{{ $album->deskripsi ?? 'Tidak ada deskripsi' }}</p>
            <p style="margin-top: 15px;"><strong>Total Foto: {{ $album->fotos->count() }}</strong></p>
        </div>

        <h2 style="color: #333; margin-bottom: 20px;">🖼️ Foto dalam Album</h2>
        
        @if($album->fotos->count() > 0)
            <div class="fotos-grid">
                @foreach($album->fotos as $foto)
                    <div class="foto-card">
                        <div class="foto-image">
                            @if($foto->lokasi_file && file_exists(storage_path('app/public/' . $foto->lokasi_file)))
                                <img src="{{ asset('storage/' . $foto->lokasi_file) }}" alt="{{ $foto->judul_foto }}">
                            @endif
                        </div>
                        <div class="foto-content">
                            <div class="foto-title">{{ $foto->judul_foto }}</div>
                            <div class="foto-desc">
                                {{ Str::limit($foto->deskripsi_foto ?? 'Tidak ada deskripsi', 60) }}
                            </div>
                            <div class="foto-meta">
                                <strong>Pembuat:</strong> {{ $foto->user->nama_lengkap ?? 'Unknown' }}<br>
                                <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($foto->tanggal_unggah)->format('d/m/Y') }}
                            </div>
                            <div class="foto-stats">
                                <div class="stat-item">💬 {{ $foto->komentars->count() }}</div>
                                <div class="stat-item">❤️ {{ $foto->likes->count() }}</div>
                            </div>
                            <a href="{{ route('gallery.foto', $foto->foto_id) }}" class="btn" style="width: 100%; text-align: center; display: block;">Lihat Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-message">📭 Album ini belum memiliki foto</div>
        @endif
    </div>
</body>
</html>
