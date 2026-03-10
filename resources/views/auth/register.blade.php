@extends('layouts.app')

@section('title', 'Register')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html, body {
        height: 100%;
        width: 100%;
    }

    body {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }

    .navbar {
        background: rgba(255, 255, 255, 0.95) !important;
        backdrop-filter: blur(10px) !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        padding: 1rem 0 !important;
    }

    .navbar-brand {
        font-size: 1.5em !important;
        font-weight: 700;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .navbar a, .navbar span {
        color: #333 !important;
        transition: color 0.3s ease;
    }

    .navbar a:hover {
        color: #667eea !important;
    }

    .register-wrapper {
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 80px 20px 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .register-container {
        background: white;
        border-radius: 20px;
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.25);
        overflow: hidden;
        max-width: 550px;
        width: 100%;
        animation: slideUp 0.6s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(40px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .register-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 50px 40px;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .register-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.1) 0%, transparent 50%);
        pointer-events: none;
    }

    .register-emoji {
        font-size: 60px;
        margin-bottom: 15px;
        display: inline-block;
        animation: bounce 3s infinite ease-in-out;
        position: relative;
        z-index: 1;
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    .register-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }

    .register-subtitle {
        font-size: 14px;
        color: rgba(255,255,255,0.85);
        position: relative;
        z-index: 1;
    }

    .register-form {
        padding: 45px 40px;
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }

    .register-form::-webkit-scrollbar {
        width: 6px;
    }

    .register-form::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .register-form::-webkit-scrollbar-thumb {
        background: #667eea;
        border-radius: 10px;
    }

    .register-form::-webkit-scrollbar-thumb:hover {
        background: #764ba2;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #555;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 0.7px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e8e8e8;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: inherit;
        background: #fafafa;
    }

    .form-group input::placeholder,
    .form-group textarea::placeholder {
        color: #bbb;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #667eea;
        background-color: #f0f2ff;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        transform: translateY(-2px);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .form-row .form-group {
        margin-bottom: 0;
    }

    .error {
        color: #e74c3c;
        font-size: 11px;
        margin-top: 5px;
        display: block;
        font-weight: 500;
    }

    .register-btn {
        width: 100%;
        padding: 13px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 25px;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .register-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.5);
    }

    .register-btn:active {
        transform: translateY(-1px);
    }

    .register-footer {
        text-align: center;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e8e8e8;
    }

    .register-footer p {
        font-size: 13px;
        color: #999;
        margin: 0;
    }

    .register-footer a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
        margin-left: 5px;
    }

    .register-footer a:hover {
        color: #764ba2;
        transform: translateX(3px);
    }

    .success-message {
        background: #d4edda;
        color: #155724;
        padding: 12px 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-size: 13px;
        border-left: 4px solid #28a745;
    }

    @media (max-width: 768px) {
        .register-wrapper {
            padding: 60px 20px 30px;
        }

        .register-container {
            border-radius: 15px;
        }

        .register-header {
            padding: 40px 30px;
        }

        .register-emoji {
            font-size: 50px;
            margin-bottom: 12px;
        }

        .register-title {
            font-size: 24px;
        }

        .register-subtitle {
            font-size: 13px;
        }

        .register-form {
            padding: 35px 25px;
            max-height: calc(100vh - 180px);
        }

        .form-row {
            grid-template-columns: 1fr;
            gap: 15px;
        }

        .form-row .form-group {
            margin-bottom: 5px;
        }
    }

    @media (max-width: 480px) {
        .register-header {
            padding: 35px 25px;
        }

        .register-form {
            padding: 30px 20px;
        }

        .register-title {
            font-size: 22px;
        }
    }
</style>

<div class="register-wrapper">
    <div class="register-container">
        <div class="register-header">
            <div class="register-emoji">✨</div>
            <div class="register-title">Bergabunglah</div>
            <div class="register-subtitle">Buat akun baru dan mulai bagikan moment Anda</div>
        </div>

        <div class="register-form">
            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('auth.register') }}">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            value="{{ old('username') }}" 
                            placeholder="Username unik"
                            required
                        >
                        @error('username')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            placeholder="your@email.com"
                            required
                        >
                        @error('email')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input 
                        type="text" 
                        id="nama_lengkap" 
                        name="nama_lengkap" 
                        value="{{ old('nama_lengkap') }}" 
                        placeholder="Nama lengkap Anda"
                        required
                    >
                    @error('nama_lengkap')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea 
                        id="alamat" 
                        name="alamat" 
                        placeholder="Alamat tempat tinggal"
                        style="resize: none; min-height: 65px;"
                    >{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            placeholder="Min 8 karakter"
                            required
                        >
                        @error('password')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi</label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            placeholder="Ulangi password"
                            required
                        >
                        @error('password_confirmation')
                            <span class="error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="register-btn">Daftar Sekarang</button>

                <div class="register-footer">
                    <p>Sudah punya akun? <a href="{{ route('auth.showLogin') }}">Masuk →</a></p>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
