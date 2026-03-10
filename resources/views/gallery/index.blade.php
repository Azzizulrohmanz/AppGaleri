<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Foto</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', sans-serif;
            background: #f8f9fa;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .navbar-brand {
            font-size: 1.4em;
            font-weight: 700;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .navbar-links {
            display: flex;
            gap: 20px;
            align-items: center;
            flex-wrap: wrap;
        }

        .navbar-links a {
            color: #666;
            text-decoration: none;
            font-size: 0.95em;
            font-weight: 500;
            transition: all 0.3s ease;
            padding: 6px 10px;
            border-radius: 4px;
        }

        .navbar-links a:not([style*="background"]):not([style*="color: #667eea"]):hover {
            color: #667eea;
        }

        .navbar-links a[style*="background: linear-gradient"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .navbar-links a[style*="background: #f0f2ff"]:hover {
            background: #e8eaff !important;
            transform: translateY(-2px);
        }

        .navbar-links button {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            font-size: 0.95em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .navbar-links button:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Hero Section */
        .hero {
            text-align: center;
            padding: 60px 20px 40px;
        }

        .hero h1 {
            font-size: 2.5em;
            font-weight: 700;
            margin-bottom: 15px;
            color: #1a1a1a;
        }

        .hero p {
            font-size: 1.05em;
            color: #666;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Sections */
        .section {
            margin-bottom: 60px;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 30px;
            justify-content: space-between;
        }

        .section-title {
            font-size: 1.6em;
            font-weight: 700;
            color: #1a1a1a;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-count {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: 600;
        }

        /* Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 24px;
        }

        @media (max-width: 768px) {
            .grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 16px;
            }
            
            .navbar-links {
                gap: 12px;
                font-size: 0.85em;
                flex-wrap: wrap;
            }

            .navbar-links a {
                padding: 5px 8px;
            }

            .navbar-links a[style*="padding: 8px 16px"] {
                padding: 6px 12px !important;
                font-size: 0.85em;
            }
        }

        /* Cards */
        .card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .card-image {
            width: 100%;
            height: 180px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5em;
            position: relative;
            overflow: hidden;
            background-size: cover;
            background-position: center;
        }

        .card-image::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.2) 0%, transparent 50%);
            pointer-events: none;
            z-index: 2;
        }

        .card-image-secondary {
            background: linear-gradient(135deg, #12c2e9 0%, #c471ed 100%);
        }

        .card-image-tertiary {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: relative;
            z-index: 1;
        }

        .card-image .avatar {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3em;
            font-weight: 700;
            color: white;
            position: relative;
            z-index: 1;
            text-transform: uppercase;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .card-content {
            padding: 24px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            font-size: 1.15em;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 10px;
            line-height: 1.4;
        }

        .card-description {
            color: #666;
            font-size: 0.9em;
            line-height: 1.5;
            margin-bottom: 12px;
            flex: 1;
        }

        .card-meta {
            font-size: 0.85em;
            color: #999;
            margin-bottom: 12px;
            line-height: 1.6;
        }

        .card-meta strong {
            color: #333;
        }

        .stats {
            display: flex;
            gap: 8px;
            margin: 12px 0;
            flex-wrap: wrap;
        }

        .stat-item {
            background: #f0f2ff;
            color: #667eea;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.8em;
            font-weight: 600;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 0.9em;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-align: center;
            width: 100%;
            margin-top: auto;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
        }

        .btn:active {
            transform: translateY(0);
        }

        .empty-message {
            text-align: center;
            padding: 60px 20px;
            color: #999;
            font-size: 1.05em;
        }

        .empty-icon {
            font-size: 3em;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        @media (max-width: 768px) {
            .hero {
                padding: 40px 20px 30px;
            }

            .hero h1 {
                font-size: 1.8em;
            }

            .hero p {
                font-size: 1em;
            }

            .section-title {
                font-size: 1.3em;
            }

            .navbar .container {
                flex-direction: column;
                gap: 15px;
            }

            .navbar-links {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 480px) {
            .hero h1 {
                font-size: 1.5em;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }

        /* Upload Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 200;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 90%;
            max-width: 500px;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .modal-header {
            font-size: 1.5em;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1a1a1a;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5em;
            cursor: pointer;
            color: #999;
            transition: color 0.3s ease;
        }

        .modal-close:hover {
            color: #333;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 0.95em;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.95em;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        .btn-submit {
            flex: 1;
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 0.95em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
        }

        .btn-cancel {
            flex: 1;
            padding: 12px 20px;
            background: #f0f2ff;
            color: #667eea;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 0.95em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: #e8eaff;
        }

        .upload-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
            padding: 8px 16px !important;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            border: none;
        }

        .upload-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .file-input-wrapper {
            position: relative;
            overflow: hidden;
        }

        .file-input-wrapper input[type="file"] {
            position: absolute;
            left: -9999px;
        }

        .file-input-label {
            display: block;
            padding: 12px;
            background: #f8f9fa;
            border: 2px dashed #667eea;
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
            color: #667eea;
        }

        .file-input-label:hover {
            background: #f0f2ff;
            border-color: #764ba2;
        }

        .file-name {
            font-size: 0.9em;
            color: #666;
            margin-top: 8px;
        }

        .loading {
            display: none;
            text-align: center;
            margin: 20px 0;
        }

        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .alert {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 0.95em;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="navbar">
        <div class="container">
            <div class="navbar-brand">📸 Galeri Foto</div>
            <div class="navbar-links">
                <a href="{{ route('gallery.index') }}">Beranda</a>
                @if(Session::has('user_id'))
                    <a href="#users">Pengguna</a>
                    <a href="#albums">Album</a>
                    <a href="#fotos">Foto</a>
                    <button onclick="openUploadModal()" class="upload-btn" style="padding: 8px 16px !important;">📤 Upload Foto</button>
                    <button onclick="openAlbumModal()" class="upload-btn" style="padding: 8px 16px !important;">📚 Album Baru</button>
                    <a href="{{ route('auth.profile') }}" style="color: #667eea; font-weight: 600;">👤 {{ Session::get('nama_lengkap') }}</a>
                    <form method="POST" action="{{ route('auth.logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: #e74c3c; cursor: pointer; font-size: 0.95em; font-weight: 600;">🚪 Logout</button>
                    </form>
                @else
                    <a href="{{ route('auth.showLogin') }}" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white !important; padding: 8px 16px; border-radius: 6px; font-weight: 600;">🔓 Login</a>
                    <a href="{{ route('auth.showRegister') }}" style="background: #f0f2ff; color: #667eea; padding: 8px 16px; border-radius: 6px; font-weight: 600;">📝 Register</a>
                @endif
            </div>
        </div>
    </div>

    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>Jelajahi Galeri Foto</h1>
            <p>Temukan momen berharga dari berbagai pengguna, album, dan fotografi yang menginspirasi</p>
        </div>
    </div>

    <div class="container">
        <!-- Section Users -->
        <div class="section" id="users">
            <div class="section-header">
                <div class="section-title">
                    👥 Pengguna
                    <span class="section-count">{{ $users->count() }}</span>
                </div>
            </div>

            @if($users->count() > 0)
                <div class="grid">
                    @foreach($users as $user)
                        <div class="card">
                            <div class="card-image">
                                <div class="avatar">{{ strtoupper(substr($user->nama_lengkap, 0, 1)) }}</div>
                            </div>
                            <div class="card-content">
                                <div class="card-title">{{ $user->nama_lengkap }}</div>
                                <div class="card-description">
                                    @username {{ $user->username }}
                                </div>
                                <div class="card-meta">
                                    📧 {{ $user->email }}<br>
                                    📍 {{ $user->alamat ?? 'Tidak ada alamat' }}
                                </div>
                                <div class="stats">
                                    <span class="stat-item">📷 {{ $user->fotos->count() }} Foto</span>
                                    <span class="stat-item">📚 {{ $user->albums->count() }} Album</span>
                                </div>
                                <a href="{{ route('gallery.user', $user->user_id) }}" class="btn">Lihat Profil</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-message">
                    <div class="empty-icon">👥</div>
                    <p>Belum ada pengguna</p>
                </div>
            @endif
        </div>

        <!-- Section Albums -->
        @if(Session::has('user_id'))
        <div class="section" id="albums">
            <div class="section-header">
                <div class="section-title">
                    📚 Album
                    <span class="section-count">{{ $albums->count() }}</span>
                </div>
            </div>

            @if($albums->count() > 0)
                <div class="grid">
                    @foreach($albums as $album)
                        <div class="card">
                            <div class="card-image card-image-secondary">
                                @if($album->fotos->count() > 0)
                                    @php
                                        $firstPhoto = $album->fotos->first();
                                    @endphp
                                    @if($firstPhoto->lokasi_file && file_exists(storage_path('app/public/' . $firstPhoto->lokasi_file)))
                                        <img src="{{ asset('storage/' . $firstPhoto->lokasi_file) }}" alt="{{ $album->nama_album }}" onerror="this.parentElement.style.backgroundImage='url(data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%22180 180%22%3E%3Crect fill=%22%2312c2e9%22 width=%22180%22 height=%22180%22/%3E%3C/svg%3E)'; this.style.display='none';">
                                    @else
                                        <span style="font-size: 3.5em; position: relative; z-index: 1;">📷</span>
                                    @endif
                                @else
                                    <span style="font-size: 3.5em; position: relative; z-index: 1;">📚</span>
                                @endif
                            </div>
                            <div class="card-content">
                                <div class="card-title">{{ $album->nama_album }}</div>
                                <div class="card-description">
                                    {{ Str::limit($album->deskripsi ?? 'Tidak ada deskripsi', 80) }}
                                </div>
                                <div class="card-meta">
                                    <strong>Pembuat:</strong> {{ $album->user->nama_lengkap ?? 'Unknown' }}<br>
                                    <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($album->tanggal_dibuat)->format('d M Y') }}
                                </div>
                                <div class="stats">
                                    <span class="stat-item">📷 {{ $album->fotos->count() }} Foto</span>
                                </div>
                                <a href="{{ route('gallery.album', $album->album_id) }}" class="btn">Buka Album</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-message">
                    <div class="empty-icon">📚</div>
                    <p>Belum ada album</p>
                </div>
            @endif
        </div>
        @endif

        <!-- Section Fotos -->
        @if(Session::has('user_id'))
        <div class="section" id="fotos">
            <div class="section-header">
                <div class="section-title">
                    📷 Semua Foto
                    <span class="section-count">{{ $fotos->count() }}</span>
                </div>
            </div>

            @if($fotos->count() > 0)
                <div class="grid">
                    @foreach($fotos as $foto)
                        <div class="card">
                            <div class="card-image card-image-secondary">
                                @if($foto->lokasi_file && file_exists(storage_path('app/public/' . $foto->lokasi_file)))
                                    <img src="{{ asset('storage/' . $foto->lokasi_file) }}" alt="{{ $foto->judul_foto }}" onerror="this.parentElement.textContent='🖼️'">
                                @else
                                    <span>🖼️</span>
                                @endif
                            </div>
                            <div class="card-content">
                                <div class="card-title">{{ $foto->judul_foto }}</div>
                                <div class="card-description">
                                    {{ Str::limit($foto->deskripsi_foto ?? 'Tidak ada deskripsi', 80) }}
                                </div>
                                <div class="card-meta">
                                    <strong>Album:</strong> {{ $foto->album->nama_album ?? 'Unknown' }}<br>
                                    <strong>Pembuat:</strong> {{ $foto->user->nama_lengkap ?? 'Unknown' }}<br>
                                    <strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($foto->tanggal_unggah)->format('d M Y') }}
                                </div>
                                <div class="stats">
                                    <span class="stat-item">💬 {{ $foto->komentars->count() }}</span>
                                    <span class="stat-item">❤️ {{ $foto->likes->count() }}</span>
                                </div>
                                <a href="{{ route('gallery.foto', $foto->foto_id) }}" class="btn">Lihat Foto</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-message">
                    <div class="empty-icon">📷</div>
                    <p>Belum ada foto</p>
                </div>
            @endif
        </div>
        @endif
    </div>

    <!-- Upload Modal -->
    @if(Session::has('user_id'))
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span>📤 Upload Foto Baru</span>
                <button class="modal-close" onclick="closeUploadModal()">&times;</button>
            </div>
            <div id="alertContainer"></div>
            <form id="uploadForm" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="judul_foto">Judul Foto *</label>
                    <input type="text" id="judul_foto" name="judul_foto" required placeholder="Masukkan judul foto">
                </div>

                <div class="form-group">
                    <label for="deskripsi_foto">Deskripsi</label>
                    <textarea id="deskripsi_foto" name="deskripsi_foto" placeholder="Masukkan deskripsi foto (opsional)"></textarea>
                </div>

                <div class="form-group">
                    <label for="album_id">Album *</label>
                    <select id="album_id" name="album_id" required>
                        <option value="">-- Pilih Album --</option>
                        @foreach($albums as $album)
                            <option value="{{ $album->album_id }}">{{ $album->nama_album }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>File Foto *</label>
                    <div class="file-input-wrapper">
                        <input type="file" id="file" name="file" accept="image/*" required onchange="updateFileName(this)">
                        <label for="file" class="file-input-label">
                            <span id="fileLabel">Klik atau drag foto di sini</span>
                        </label>
                        <div class="file-name" id="fileName"></div>
                    </div>
                </div>

                <div class="loading" id="loading">
                    <div class="spinner"></div>
                    <p>Mengunggah foto...</p>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">Upload Foto</button>
                    <button type="button" class="btn-cancel" onclick="closeUploadModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Album Modal -->
    @if(Session::has('user_id'))
    <div id="albumModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <span>📚 Album Baru</span>
                <button class="modal-close" onclick="closeAlbumModal()">&times;</button>
            </div>
            <div id="albumAlertContainer"></div>
            <form id="albumForm" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="nama_album">Nama Album *</label>
                    <input type="text" id="nama_album" name="nama_album" required placeholder="Masukkan nama album">
                </div>

                <div class="form-group">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi album (opsional)"></textarea>
                </div>

                <div class="loading" id="albumLoading">
                    <div class="spinner"></div>
                    <p>Membuat album...</p>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">Buat Album</button>
                    <button type="button" class="btn-cancel" onclick="closeAlbumModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
        function openUploadModal() {
            document.getElementById('uploadModal').classList.add('show');
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').classList.remove('show');
            document.getElementById('uploadForm').reset();
            document.getElementById('alertContainer').innerHTML = '';
            document.getElementById('fileName').innerHTML = '';
        }

        function updateFileName(input) {
            if (input.files && input.files[0]) {
                document.getElementById('fileName').textContent = '✓ ' + input.files[0].name;
            }
        }

        // Close modal when clicking outside
        document.getElementById('uploadModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeUploadModal();
            }
        });

        // Handle form submission
        document.getElementById('uploadForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const loading = document.getElementById('loading');
            const alertContainer = document.getElementById('alertContainer');

            loading.style.display = 'block';
            alertContainer.innerHTML = '';

            try {
                const response = await fetch('{{ route("foto.uploadFromGallery") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    alertContainer.innerHTML = '<div class="alert alert-success">✓ ' + data.message + '</div>';
                    setTimeout(() => {
                        closeUploadModal();
                        location.reload();
                    }, 1500);
                } else {
                    alertContainer.innerHTML = '<div class="alert alert-error">✗ ' + (data.error || 'Terjadi kesalahan') + '</div>';
                }
            } catch (error) {
                alertContainer.innerHTML = '<div class="alert alert-error">✗ Terjadi kesalahan: ' + error.message + '</div>';
            } finally {
                loading.style.display = 'none';
            }
        });

        // Album modal functions
        function openAlbumModal() {
            document.getElementById('albumModal').classList.add('show');
        }

        function closeAlbumModal() {
            document.getElementById('albumModal').classList.remove('show');
            document.getElementById('albumForm').reset();
            document.getElementById('albumAlertContainer').innerHTML = '';
        }

        // Close album modal when clicking outside
        document.getElementById('albumModal')?.addEventListener('click', function(e) {
            if (e.target === this) {
                closeAlbumModal();
            }
        });

        // Handle album form submission
        document.getElementById('albumForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const loading = document.getElementById('albumLoading');
            const alertContainer = document.getElementById('albumAlertContainer');

            loading.style.display = 'block';
            alertContainer.innerHTML = '';

            try {
                const response = await fetch('{{ route("album.createFromGallery") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await response.json();

                if (response.ok) {
                    alertContainer.innerHTML = '<div class="alert alert-success">✓ ' + data.message + '</div>';
                    setTimeout(() => {
                        closeAlbumModal();
                        location.reload();
                    }, 1500);
                } else {
                    alertContainer.innerHTML = '<div class="alert alert-error">✗ ' + (data.error || 'Terjadi kesalahan') + '</div>';
                }
            } catch (error) {
                alertContainer.innerHTML = '<div class="alert alert-error">✗ Terjadi kesalahan: ' + error.message + '</div>';
            } finally {
                loading.style.display = 'none';
            }
        });
    </script>
</body>
</html>
