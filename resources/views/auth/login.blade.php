
@extends('layouts.app')

@section('title', 'Login')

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

    .login-wrapper {
        min-height: calc(100vh - 70px);
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 80px 20px 40px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding-top: 80px;
    }

    .login-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        max-width: 900px;
        width: 100%;
        display: flex;
        animation: slideUp 0.6s ease-out;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .login-form {
        flex: 1;
        padding: 60px 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .login-image {
        flex: 1;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 120px;
        position: relative;
        overflow: hidden;
    }

    .login-image::before {
        content: '';
        position: absolute;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.15) 0%, transparent 50%);
        animation: float 20s infinite ease-in-out;
    }

    .login-image::after {
        content: '📸';
        position: relative;
        z-index: 1;
        animation: bounce 3s infinite ease-in-out;
    }

    @keyframes float {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(30px, 30px) scale(1.1); }
    }

    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-20px); }
    }

    .login-title {
        font-size: 32px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 10px;
    }

    .login-subtitle {
        font-size: 14px;
        color: #888;
        margin-bottom: 35px;
    }

    .form-group {
        margin-bottom: 22px;
        margin-top: 0;
    }

    .form-group:first-of-type {
        margin-top: 20px;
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

    .form-group input {
        width: 100%;
        padding: 13px 16px;
        border: 2px solid #e8e8e8;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: inherit;
        background: #fafafa;
    }

    .form-group input:focus {
        outline: none;
        border-color: #667eea;
        background-color: #f0f2ff;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.15);
        transform: translateY(-2px);
    }

    .form-group input::placeholder {
        color: #bbb;
    }

    .error {
        color: #e74c3c;
        font-size: 11px;
        margin-top: 6px;
        display: block;
        font-weight: 500;
    }

    .login-btn {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 15px;
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
    }

    .login-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(102, 126, 234, 0.5);
    }

    .login-btn:active {
        transform: translateY(-1px);
    }

    .login-footer {
        margin-top: 35px;
        text-align: center;
    }

    .login-footer p {
        font-size: 13px;
        color: #999;
        margin: 0;
    }

    .login-footer a {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-block;
        margin-top: 8px;
    }

    .login-footer a:hover {
        color: #764ba2;
        transform: translateX(3px);
    }

    .divider {
        margin: 30px 0 25px;
        display: flex;
        align-items: center;
        color: #ddd;
    }

    .divider::before,
    .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e8e8e8;
    }

    .divider span {
        padding: 0 12px;
        color: #bbb;
        font-size: 12px;
        font-weight: 500;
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
        .login-container {
            flex-direction: column;
        }

        .login-image {
            min-height: 250px;
            order: -1;
            font-size: 80px;
        }

        .login-form {
            padding: 40px 30px;
        }

        .login-title {
            font-size: 24px;
        }

        .login-wrapper {
            min-height: auto;
            padding: 20px;
        }
    }
</style>

<div class="login-wrapper">
    <div class="login-container">
        <div class="login-image"></div>
        <div class="login-form">
            @if (session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            <div class="login-title">Selamat Datang</div>
            <div class="login-subtitle">Masuk ke akun Galeri Foto Anda</div>

            <form method="POST" action="{{ route('auth.login') }}">
                @csrf

                <div class="form-group">
                    <label for="login">Email atau Username</label>
                    <input 
                        type="text" 
                        id="login" 
                        name="login" 
                        value="{{ old('login') }}" 
                        placeholder="Masukkan email atau username"
                        required
                    >
                    @error('login')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        placeholder="Masukkan password"
                        required
                    >
                    @error('password')
                        <span class="error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="login-btn">Masuk ke Akun</button>
            </form>

            <div class="divider">
                <span>atau</span>
            </div>

            <div class="login-footer">
                <p>Belum punya akun?</p>
                <a href="{{ route('auth.showRegister') }}">Daftar sekarang →</a>
            </div>
        </div>
    </div>
</div>
@endsection
