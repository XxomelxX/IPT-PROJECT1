<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard')</title>
    <style>
        :root {
            --bg: #08101f;
            --surface: rgba(13, 23, 42, 0.92);
            --surface-strong: rgba(7, 18, 34, 0.96);
            --text: #e2e8f0;
            --muted: #94a3b8;
            --accent: #38bdf8;
            --accent-strong: #0284c7;
            --danger: #fb7185;
            --success: #34d399;
            --radius: 24px;
        }
        * {
            box-sizing: border-box;
        }
        html {
            scroll-behavior: smooth;
        }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: radial-gradient(circle at top, rgba(56, 189, 248, 0.18), transparent 30%),
                        linear-gradient(180deg, #07101f 0%, #0c1626 100%);
            color: var(--text);
        }
        a {
            color: inherit;
            text-decoration: none;
        }
        .app-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(18px);
            background: rgba(6, 15, 27, 0.95);
            border-bottom: 1px solid rgba(148, 163, 184, 0.12);
            padding: 18px 24px;
        }
        .topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.05rem;
            letter-spacing: 0.04em;
        }
        .brand::before {
            content: '';
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 999px;
            background: linear-gradient(135deg, #38bdf8, #818cf8);
        }
        nav ul {
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        nav a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 999px;
            color: var(--muted);
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
        }
        nav a:hover,
        nav a.active {
            background: rgba(56, 189, 248, 0.14);
            color: var(--text);
            transform: translateY(-1px);
        }
        .container {
            width: min(1200px, calc(100% - 36px));
            margin: 0 auto;
            padding: 28px 0 48px;
            flex: 1;
        }
        .page-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 24px;
            align-items: flex-start;
            margin-bottom: 24px;
        }
        .page-header h1 {
            font-size: clamp(2rem, 2.5vw, 2.5rem);
            letter-spacing: -0.03em;
            margin: 0;
            color: #f8fafc;
        }
        .page-header p {
            max-width: 760px;
            color: var(--muted);
            line-height: 1.7;
            margin: 12px 0 0;
        }
        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .button,
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 999px;
            font-weight: 600;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }
        .button:hover,
        .btn:hover {
            transform: translateY(-1px);
        }
        .primary {
            color: #ffffff;
            background: linear-gradient(135deg, #38bdf8, #6366f1);
        }
        .secondary {
            color: var(--text);
            background: rgba(148, 163, 184, 0.12);
            border-color: rgba(148, 163, 184, 0.18);
        }
        .danger {
            color: #ffffff;
            background: linear-gradient(135deg, #fb7185, #f97316);
        }
        .panel {
            background: var(--surface);
            border: 1px solid rgba(148, 163, 184, 0.12);
            border-radius: var(--radius);
            box-shadow: 0 48px 120px rgba(15, 23, 42, 0.15);
            padding: 28px;
            overflow: hidden;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
        }
        .metric-card {
            background: rgba(15, 23, 42, 0.8);
            border: 1px solid rgba(56, 189, 248, 0.12);
            border-radius: 1.5rem;
            padding: 24px;
        }
        .metric-card strong {
            display: block;
            font-size: 2.5rem;
            color: #f8fafc;
            margin-bottom: 10px;
        }
        .metric-card span {
            color: var(--muted);
            font-size: 0.98rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border-radius: 1.5rem;
            overflow: hidden;
            background: rgba(15, 23, 42, 0.85);
            min-width: 700px;
        }
        thead {
            background: rgba(15, 23, 42, 0.98);
        }
        th,
        td {
            padding: 18px 20px;
            text-align: left;
            color: #e2e8f0;
            font-size: 0.95rem;
        }
        th {
            color: var(--muted);
            font-weight: 600;
            letter-spacing: 0.02em;
        }
        tbody tr {
            border-bottom: 1px solid rgba(148, 163, 184, 0.08);
        }
        tbody tr:last-child {
            border-bottom: none;
        }
        tbody tr:hover {
            background: rgba(56, 189, 248, 0.08);
        }
        .pill {
            display: inline-flex;
            align-items: center;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(96, 165, 250, 0.14);
            color: #bfdbfe;
            font-size: 0.84rem;
            font-weight: 600;
        }
        .form-panel {
            background: rgba(15, 23, 42, 0.88);
            border: 1px solid rgba(148, 163, 184, 0.1);
            border-radius: 1.5rem;
            padding: 28px;
            max-width: 720px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-size: 0.95rem;
            margin-bottom: 10px;
            color: #cbd5e1;
            font-weight: 600;
        }
        input,
        select,
        textarea {
            width: 100%;
            min-height: 48px;
            padding: 14px 16px;
            border-radius: 16px;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background: rgba(15, 23, 42, 0.96);
            color: var(--text);
            font-size: 1rem;
        }
        textarea {
            min-height: 120px;
            resize: vertical;
        }
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: rgba(56, 189, 248, 0.7);
            box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.12);
        }
        .field-note {
            display: block;
            margin-top: 8px;
            color: rgba(148, 163, 184, 0.95);
            font-size: 0.9rem;
        }
        .alert {
            padding: 16px 20px;
            border-radius: 1rem;
            margin-bottom: 24px;
            border: 1px solid rgba(148, 163, 184, 0.12);
            background: rgba(15, 23, 42, 0.88);
            color: var(--text);
        }
        .alert ul {
            margin: 0;
            padding-left: 1.2rem;
        }
        .alert-success {
            border-color: rgba(52, 211, 153, 0.3);
        }
        .alert-error {
            border-color: rgba(251, 113, 133, 0.3);
        }
        .empty-state {
            background: rgba(15, 23, 42, 0.88);
            padding: 40px 30px;
            border-radius: 1.5rem;
            text-align: center;
            color: var(--muted);
        }
        .empty-state a {
            color: #38bdf8;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .pagination {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 22px;
        }
        .pagination a,
        .pagination span {
            padding: 10px 14px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.16);
            background: rgba(15, 23, 42, 0.95);
            color: var(--text);
        }
        .pagination .active {
            background: linear-gradient(135deg, #38bdf8, #6366f1);
            border-color: transparent;
            color: #ffffff;
        }
        footer {
            color: var(--muted);
            text-align: center;
            padding: 20px 0 12px;
            font-size: 0.92rem;
        }
        @media (max-width: 900px) {
            .container {
                width: min(100%, calc(100% - 28px));
            }
            table {
                min-width: 100%;
            }
        }
        @media (max-width: 680px) {
            header {
                padding: 16px 18px;
            }
            .topbar {
                flex-direction: column;
                align-items: stretch;
            }
            .page-header {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="app-shell">
    <header>
        <div class="topbar">
            <div class="brand">Product Management</div>
            <nav>
                <ul>
                    <li><a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Dashboard</a></li>
                    <li><a href="/categories" class="{{ request()->is('categories*') ? 'active' : '' }}">Categories</a></li>
                    <li><a href="/products" class="{{ request()->is('products*') ? 'active' : '' }}">Products</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        @if($message = Session::get('success'))
            <div class="alert alert-success">
                {{ $message }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>

    <footer>CRUD Laravel Project</footer>
</div>
</body>
</html>
