<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Station Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --black:   #0a0a0a;
            --white:   #ffffff;
            --gray-50: #fafafa;
            --gray-100:#f4f4f5;
            --gray-200:#e4e4e7;
            --gray-400:#a1a1aa;
            --gray-600:#52525b;
            --gray-800:#27272a;
            --green:   #16a34a;
            --red:     #dc2626;
            --radius:  6px;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--gray-50);
            color: var(--black);
            min-height: 100vh;
            font-size: 0.9rem;
            line-height: 1.6;
        }

        /* ── Top bar ── */
        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 0 2rem;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .topbar-brand {
            font-weight: 600;
            font-size: 0.95rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            color: var(--black);
            text-decoration: none;
        }

        .topbar-nav {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .topbar-nav a {
            text-decoration: none;
            color: var(--gray-600);
            font-size: 0.875rem;
            padding: 0.375rem 0.75rem;
            border-radius: var(--radius);
            transition: background 0.15s, color 0.15s;
        }

        .topbar-nav a:hover { background: var(--gray-100); color: var(--black); }
        .topbar-nav a.active { background: var(--black); color: var(--white); }

        .topbar-actions { display: flex; align-items: center; gap: 0.5rem; }

        /* ── Page wrapper ── */
        .page { max-width: 960px; margin: 2.5rem auto; padding: 0 2rem 4rem; }

        /* ── Page header ── */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 1.75rem;
        }
        .page-title { font-size: 1.25rem; font-weight: 600; }
        .page-subtitle { font-size: 0.8rem; color: var(--gray-400); margin-top: 0.2rem; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 1rem;
            font-size: 0.8rem;
            font-weight: 500;
            font-family: inherit;
            border: 1px solid transparent;
            border-radius: var(--radius);
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
            white-space: nowrap;
        }
        .btn-primary   { background: var(--black); color: var(--white); border-color: var(--black); }
        .btn-primary:hover   { background: var(--gray-800); }
        .btn-ghost     { background: transparent; color: var(--gray-600); border-color: var(--gray-200); }
        .btn-ghost:hover     { background: var(--gray-100); color: var(--black); }
        .btn-success   { background: var(--green); color: var(--white); border-color: var(--green); }
        .btn-muted     { background: var(--gray-100); color: var(--gray-600); border-color: var(--gray-200); }
        .btn-danger    { background: var(--red); color: var(--white); border-color: var(--red); }
        .btn-danger:hover    { opacity: 0.85; }
        .btn-sm { padding: 0.3rem 0.65rem; font-size: 0.75rem; }

        /* ── Card ── */
        .card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: var(--radius);
            overflow: hidden;
        }

        /* ── Table ── */
        table { width: 100%; border-collapse: collapse; }
        thead th {
            padding: 0.65rem 1rem;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--gray-400);
            border-bottom: 1px solid var(--gray-200);
            background: var(--gray-50);
            text-align: left;
        }
        tbody td { padding: 0.85rem 1rem; border-bottom: 1px solid var(--gray-100); vertical-align: middle; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover { background: var(--gray-50); }

        /* ── Alert ── */
        .alert {
            padding: 0.75rem 1rem;
            border-radius: var(--radius);
            font-size: 0.85rem;
            margin-bottom: 1.25rem;
            border: 1px solid;
        }
        .alert-success { background: #f0fdf4; color: #15803d; border-color: #bbf7d0; }
        .alert-error   { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }

        /* ── Badge ── */
        .badge {
            display: inline-block;
            padding: 0.2rem 0.5rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .badge-dark  { background: var(--gray-100); color: var(--gray-600); }

        /* ── Form elements ── */
        label.field-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--gray-600);
            margin-bottom: 0.4rem;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea,
        select {
            width: 100%;
            padding: 0.55rem 0.75rem;
            font-size: 0.875rem;
            font-family: inherit;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius);
            background: var(--white);
            color: var(--black);
            transition: border-color 0.15s, box-shadow 0.15s;
            outline: none;
        }
        input:focus,
        textarea:focus,
        select:focus {
            border-color: var(--black);
            box-shadow: 0 0 0 3px rgba(10,10,10,0.06);
        }
        textarea { resize: vertical; min-height: 100px; }

        .form-group { margin-bottom: 1.5rem; }

        /* ── Divider ── */
        .divider { border: none; border-top: 1px solid var(--gray-100); margin: 1.5rem 0; }
    </style>
</head>
<body>
    <nav class="topbar">
        <a href="{{ route('admin.index') }}" class="topbar-brand">⊞ Station Admin</a>
        @auth
            <div class="topbar-nav">
                <a href="{{ route('admin.index') }}" @class(['active' => request()->routeIs('admin.index')])>Announcements</a>
                <a href="{{ route('admin.languages.index') }}" @class(['active' => request()->routeIs('admin.languages.index')])>Languages</a>
            </div>
        @endauth
        <div class="topbar-actions">
            <a href="{{ route('display.board') }}" class="btn btn-ghost btn-sm" target="_blank">↗ Live Board</a>
            @auth
                <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm" style="color: var(--red);">Logout</button>
                </form>
            @else
                @if(!request()->routeIs('login'))
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Admin Login</a>
                @endif
            @endauth
        </div>
    </nav>

    <main class="page">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
