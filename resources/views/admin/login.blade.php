@extends('layouts.app')

@section('title', 'Admin Login — JobYaari')

@section('head')
<style>
    .login-wrapper {
        min-height: calc(100vh - 128px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: var(--ink);
    }
    .login-box {
        background: #fff;
        border-radius: 16px;
        padding: 2.5rem;
        width: 100%;
        max-width: 420px;
        box-shadow: 0 24px 80px rgba(0,0,0,0.4);
    }
    .login-logo {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 900;
        color: var(--ink);
        text-align: center;
        margin-bottom: 0.25rem;
    }
    .login-logo span { color: var(--accent); }
    .login-sub {
        text-align: center;
        color: var(--muted);
        font-size: 0.875rem;
        margin-bottom: 2rem;
    }
    .form-group { margin-bottom: 1.25rem; }
    .form-group label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 0.4rem;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }
    .form-group input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 1.5px solid var(--border);
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.9rem;
        outline: none;
        transition: border-color 0.2s;
        background: var(--cream);
    }
    .form-group input:focus { border-color: var(--accent); background: #fff; }
    .btn-login {
        width: 100%;
        padding: 0.85rem;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.95rem;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.2s, transform 0.1s;
        margin-top: 0.5rem;
    }
    .btn-login:hover { background: #a50d26; }
    .btn-login:active { transform: scale(0.98); }
    .error-msg {
        background: #f8d7da;
        color: #721c24;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        margin-bottom: 1.25rem;
        border-left: 4px solid var(--accent);
    }
</style>
@endsection

@section('content')
<div class="login-wrapper">
    <div class="login-box">
        <div class="login-logo">Job<span>Yaari</span></div>
        <p class="login-sub">Admin Panel — Please sign in</p>

        @if(session('error'))
            <div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="admin@jobyaari.com" required>
                @error('email') <small style="color:var(--accent)">{{ $message }}</small> @enderror
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-login">Sign In <i class="fas fa-arrow-right"></i></button>
        </form>
    </div>
</div>
@endsection