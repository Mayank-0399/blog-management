<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JobYaari Blog')</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink: #0d0d0d;
            --cream: #faf7f2;
            --accent: #c8102e;
            --accent-light: #ff3355;
            --muted: #6b6b6b;
            --border: #e8e3db;
            --card-bg: #ffffff;
            --shadow: 0 4px 24px rgba(0,0,0,0.08);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--ink);
            line-height: 1.6;
        }

        /* NAV */
        nav {
            background: var(--ink);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 64px;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 20px rgba(0,0,0,0.3);
        }

        .nav-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 900;
            color: #fff;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-brand span { color: var(--accent); }

        .nav-links a {
            color: rgba(255,255,255,0.75);
            text-decoration: none;
            margin-left: 2rem;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: #fff; }

        /* MAIN */
        main { min-height: calc(100vh - 64px); }

        /* FOOTER */
        footer {
            background: var(--ink);
            color: rgba(255,255,255,0.5);
            text-align: center;
            padding: 1.5rem;
            font-size: 0.85rem;
        }

        footer a { color: var(--accent); text-decoration: none; }

        /* FLASH MESSAGES */
        .flash {
            padding: 0.9rem 1.5rem;
            border-radius: 6px;
            margin: 1rem 2rem;
            font-size: 0.9rem;
            font-weight: 500;
        }
        .flash-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .flash-error   { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }

        /* RESPONSIVE NAV */
        @media (max-width: 600px) {
            .nav-links a { margin-left: 1rem; font-size: 0.8rem; }
            .nav-brand { font-size: 1.3rem; }
        }
    </style>
    @yield('head')
</head>
<body>
<nav>
    <a href="{{ route('blogs.index') }}" class="nav-brand">Job<span>Yaari</span></a>
    <div class="nav-links">
        <a href="{{ route('blogs.index') }}">Blogs</a>
        <a href="{{ route('admin.login') }}">Admin</a>
    </div>
</nav>

<main>
    @if(session('success'))
        <div class="flash flash-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="flash flash-error">{{ session('error') }}</div>
    @endif
    @yield('content')
</main>

<footer>
    &copy; {{ date('Y') }} <a href="{{ route('blogs.index') }}">JobYaari</a>. All rights reserved.
</footer>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
@yield('scripts')
</body>
</html>