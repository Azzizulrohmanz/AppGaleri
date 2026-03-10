<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $foto->judul_foto }} - Foto</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
        .foto-container {
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .foto-display {
            width: 100%;
            height: 400px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8em;
            color: rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .foto-display img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .foto-display-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8em;
            color: rgba(255, 255, 255, 0.3);
            width: 100%;
            height: 100%;
        }
        .foto-info {
            padding: 30px;
        }
        .foto-header {
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .foto-header h1 {
            font-size: 2em;
            color: #333;
            margin-bottom: 10px;
        }
        .foto-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        .meta-item {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
        }
        .meta-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9em;
        }
        .meta-value {
            color: #333;
            font-size: 1.1em;
            margin-top: 5px;
        }
        .stats-row {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        .stat-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 5px;
            text-align: center;
            flex: 1;
        }
        .stat-number {
            font-size: 2em;
            font-weight: bold;
        }
        .stat-label {
            font-size: 0.9em;
            margin-top: 5px;
        }
        .description {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-top: 20px;
            line-height: 1.6;
            color: #555;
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
        .komentars-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .komentar-item {
            background: white;
            border-left: 4px solid #007bff;
            padding: 15px;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .komentar-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .komentar-author {
            font-weight: bold;
            color: #333;
        }
        .komentar-date {
            color: #999;
            font-size: 0.9em;
        }
        .komentar-text {
            color: #666;
            line-height: 1.5;
        }
        .empty-message {
            text-align: center;
            padding: 30px;
            color: #999;
            background-color: #f9f9f9;
            border-radius: 5px;
        }
        .back-link {
            display: inline-block;
            margin-bottom: 20px;
        }
        /* Like Button */
        .like-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 24px;
            border: 2px solid #e74c3c;
            background: white;
            color: #e74c3c;
            border-radius: 25px;
            cursor: pointer;
            font-size: 1em;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .like-btn:hover {
            background: #fdf0ef;
        }
        .like-btn.liked {
            background: #e74c3c;
            color: white;
        }
        .like-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .like-btn .heart {
            font-size: 1.2em;
            transition: transform 0.3s ease;
        }
        .like-btn:hover .heart {
            transform: scale(1.2);
        }
        /* Comment Form */
        .comment-form {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .comment-form textarea {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95em;
            resize: vertical;
            min-height: 50px;
            transition: border-color 0.3s;
        }
        .comment-form textarea:focus {
            outline: none;
            border-color: #007bff;
        }
        .comment-form button {
            padding: 12px 24px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: background 0.3s;
            align-self: flex-end;
        }
        .comment-form button:hover {
            background: #0056b3;
        }
        .comment-form button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        .login-prompt {
            background: #f0f7ff;
            border: 1px solid #b8daff;
            padding: 15px 20px;
            border-radius: 8px;
            text-align: center;
            margin-bottom: 20px;
            color: #004085;
        }
        .login-prompt a {
            color: #007bff;
            font-weight: 600;
            text-decoration: none;
        }
        .login-prompt a:hover {
            text-decoration: underline;
        }
        .alert-msg {
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 10px;
            display: none;
        }
        .alert-msg.success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-msg.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('gallery.index') }}" class="btn btn-secondary back-link">← Kembali ke Galeri</a>
        @if($foto->album)
            <a href="{{ route('gallery.album', $foto->album->album_id) }}" class="btn btn-secondary back-link">← Kembali ke Album</a>
        @endif

        <div class="foto-container">
            <div class="foto-display">
                @if($foto->lokasi_file && file_exists(storage_path('app/public/' . $foto->lokasi_file)))
                    <img src="{{ asset('storage/' . $foto->lokasi_file) }}" alt="{{ $foto->judul_foto }}" onerror="this.style.display='none'">
                @else
                    <div class="foto-display-placeholder">🖼️</div>
                @endif
            </div>
            <div class="foto-info">
                <div class="foto-header">
                    <h1>{{ $foto->judul_foto }}</h1>
                    <div class="stats-row">
                        <div class="stat-box">
                            <div class="stat-number" id="like-count">{{ $foto->likes->count() }}</div>
                            <div class="stat-label">❤️ Like</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-number" id="comment-count">{{ $foto->komentars->count() }}</div>
                            <div class="stat-label">💬 Komentar</div>
                        </div>
                    </div>
                    <div style="margin-top: 15px;">
                        @if(session()->has('user_id'))
                            <button class="like-btn {{ $foto->likes->where('user_id', session('user_id'))->count() > 0 ? 'liked' : '' }}" id="like-btn" onclick="toggleLike()">
                                <span class="heart">{{ $foto->likes->where('user_id', session('user_id'))->count() > 0 ? '❤️' : '🤍' }}</span>
                                <span id="like-text">{{ $foto->likes->where('user_id', session('user_id'))->count() > 0 ? 'Batal Suka' : 'Suka' }}</span>
                            </button>
                        @else
                            <div class="login-prompt">
                                <a href="{{ route('auth.showLogin') }}">Login</a> untuk menyukai foto ini
                            </div>
                        @endif
                    </div>
                </div>

                <div class="foto-meta">
                    <div class="meta-item">
                        <div class="meta-label">📷 Pembuat Foto</div>
                        <div class="meta-value">
                            <a href="{{ route('gallery.user', $foto->user->user_id) }}" style="color: #007bff; text-decoration: none;">
                                {{ $foto->user->nama_lengkap ?? 'Unknown' }}
                            </a>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">📚 Album</div>
                        <div class="meta-value">
                            <a href="{{ route('gallery.album', $foto->album->album_id) }}" style="color: #007bff; text-decoration: none;">
                                {{ $foto->album->nama_album ?? 'Unknown' }}
                            </a>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">📅 Tanggal Unggah</div>
                        <div class="meta-value">{{ \Carbon\Carbon::parse($foto->tanggal_unggah)->format('d MMMM Y', 'id') }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">🖥️ Lokasi File</div>
                        <div class="meta-value" style="word-break: break-all; font-size: 0.9em;">{{ $foto->lokasi_file }}</div>
                    </div>
                </div>

                @if($foto->deskripsi_foto)
                    <div class="description">
                        <strong>📝 Deskripsi:</strong><br>
                        {{ $foto->deskripsi_foto }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Komentars Section -->
        <div class="section-title">💬 Komentar (<span id="comment-section-count">{{ $foto->komentars->count() }}</span>)</div>

        <!-- Comment Form -->
        @if(session()->has('user_id'))
            <div id="comment-alert" class="alert-msg"></div>
            <form class="comment-form" id="comment-form" onsubmit="addComment(event)">
                <textarea id="comment-input" placeholder="Tulis komentar..." maxlength="500" required></textarea>
                <button type="submit" id="comment-btn">Kirim</button>
            </form>
        @else
            <div class="login-prompt" style="margin-bottom: 20px;">
                <a href="{{ route('auth.showLogin') }}">Login</a> untuk memberikan komentar
            </div>
        @endif

        <div class="komentars-list" id="komentars-list">
        @if($foto->komentars->count() > 0)
            @foreach($foto->komentars->sortByDesc('tanggal_komentar') as $komentar)
                <div class="komentar-item">
                    <div class="komentar-header">
                        <div>
                            <div class="komentar-author">
                                {{ $komentar->user->nama_lengkap ?? 'Unknown' }}
                            </div>
                            <div class="komentar-date">
                                {{ \Carbon\Carbon::parse($komentar->tanggal_komentar)->format('d/m/Y H:i') }}
                            </div>
                        </div>
                    </div>
                    <div class="komentar-text">{{ $komentar->isi_komentar }}</div>
                </div>
            @endforeach
        @else
            <div class="empty-message" id="empty-comment-msg">Belum ada komentar</div>
        @endif
        </div>

        <!-- Likes Section -->
        <div class="section-title">❤️ Yang Menyukai ({{ $foto->likes->count() }})</div>
        @if($foto->likes->count() > 0)
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
                @foreach($foto->likes as $like)
                    <div style="background: white; padding: 15px; border-radius: 5px; box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1); text-align: center;">
                        <a href="{{ route('gallery.user', $like->user->user_id) }}" style="color: #007bff; text-decoration: none; font-weight: bold;">
                            👤 {{ $like->user->nama_lengkap ?? 'Unknown' }}
                        </a>
                        <div style="color: #999; font-size: 0.85em; margin-top: 5px;">
                            {{ \Carbon\Carbon::parse($like->tanggal_like)->format('d/m/Y') }}
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-message">Belum ada yang menyukai foto ini</div>
        @endif
    </div>

    <script>
        const fotoId = {{ $foto->foto_id }};
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        function toggleLike() {
            const btn = document.getElementById('like-btn');
            btn.disabled = true;

            fetch(`/foto/${fotoId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const likeCount = document.getElementById('like-count');
                    const likeText = document.getElementById('like-text');
                    const heart = btn.querySelector('.heart');
                    let count = parseInt(likeCount.textContent);

                    if (data.liked) {
                        btn.classList.add('liked');
                        heart.textContent = '❤️';
                        likeText.textContent = 'Batal Suka';
                        likeCount.textContent = count + 1;
                    } else {
                        btn.classList.remove('liked');
                        heart.textContent = '🤍';
                        likeText.textContent = 'Suka';
                        likeCount.textContent = count - 1;
                    }
                }
            })
            .catch(() => alert('Terjadi kesalahan, coba lagi.'))
            .finally(() => btn.disabled = false);
        }

        function addComment(e) {
            e.preventDefault();
            const input = document.getElementById('comment-input');
            const btn = document.getElementById('comment-btn');
            const alertEl = document.getElementById('comment-alert');
            const text = input.value.trim();

            if (!text) return;

            btn.disabled = true;
            btn.textContent = 'Mengirim...';

            fetch(`/foto/${fotoId}/komentar`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ isi_komentar: text })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Remove empty message if exists
                    const emptyMsg = document.getElementById('empty-comment-msg');
                    if (emptyMsg) emptyMsg.remove();

                    // Add new comment at top of list
                    const list = document.getElementById('komentars-list');
                    const userName = data.komentar.user ? data.komentar.user.nama_lengkap : 'Anda';
                    const now = new Date();
                    const dateStr = now.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' });

                    const div = document.createElement('div');
                    div.className = 'komentar-item';
                    div.innerHTML = `
                        <div class="komentar-header">
                            <div>
                                <div class="komentar-author">${escapeHtml(userName)}</div>
                                <div class="komentar-date">${dateStr}</div>
                            </div>
                        </div>
                        <div class="komentar-text">${escapeHtml(data.komentar.isi_komentar)}</div>
                    `;
                    list.insertBefore(div, list.firstChild);

                    // Update counts
                    const commentCount = document.getElementById('comment-count');
                    const sectionCount = document.getElementById('comment-section-count');
                    const newCount = parseInt(commentCount.textContent) + 1;
                    commentCount.textContent = newCount;
                    sectionCount.textContent = newCount;

                    input.value = '';

                    alertEl.className = 'alert-msg success';
                    alertEl.textContent = 'Komentar berhasil ditambahkan!';
                    alertEl.style.display = 'block';
                    setTimeout(() => alertEl.style.display = 'none', 3000);
                } else {
                    alertEl.className = 'alert-msg error';
                    alertEl.textContent = data.error || 'Gagal menambahkan komentar';
                    alertEl.style.display = 'block';
                }
            })
            .catch(() => {
                alertEl.className = 'alert-msg error';
                alertEl.textContent = 'Terjadi kesalahan, coba lagi.';
                alertEl.style.display = 'block';
            })
            .finally(() => {
                btn.disabled = false;
                btn.textContent = 'Kirim';
            });
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>
</body>
</html>
