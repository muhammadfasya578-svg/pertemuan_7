<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sistem Inventaris Lab')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f5f7fa;
            color: #1f2937;
        }

        nav {
            background: #0f4c81;
            color: white;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-right: 14px;
        }

        .container {
            width: 92%;
            margin: 24px auto;
            background: white;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #d8dee9;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th,
        td {
            border: 1px solid #d1d5db;
            padding: 9px;
            text-align: left;
        }

        th {
            background: #eaf4ff;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 9px;
            margin-top: 4px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-top: 12px;
        }

        button,
        .btn {
            background: #0f4c81;
            color: white;
            border: 0;
            padding: 9px 14px;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-danger {
            background: #b91c1c;
        }

        .btn-secondary {
            background: #64748b;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 10px;
            border-radius: 6px;
        }

        .alert-error {
            color: #b91c1c;
            font-size: 14px;
            margin-top: 4px;
        }

        .muted {
            color: #64748b;
            font-size: 14px;
        }

        .inline {
            display: inline;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin: 16px 0;
        }

        .card {
            background: #eaf4ff;
            padding: 16px;
            border-radius: 10px;
            border: 1px solid #bfdbfe;
        }

        .card h3 {
            margin: 0 0 8px 0;
            font-size: 14px;
            color: #475569;
        }

        .card strong {
            font-size: 28px;
            color: #0f4c81;
        }

        .grid-chart {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 18px;
        }

        .chart-box {
            border: 1px solid #d1d5db;
            border-radius: 10px;
            padding: 16px;
            background: #ffffff;
        }

        .file-preview {
            margin: 8px 0;
            padding: 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }

        img {
            border-radius: 6px;
            border: 1px solid #d1d5db;
            object-fit: cover;
        }

        @media (max-width: 900px) {

            .cards,
            .grid-chart {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <nav>
        <div>
            <strong>Sistem Inventaris Lab</strong>
            @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('inventaris.index') }}">Inventaris</a>
            @endauth
        </div>
        <div>
            @auth
            {{ auth()->user()->name }} ({{ auth()->user()->role }})
            <form class="inline" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary">Logout</button>
            </form>
            @endauth
        </div>
    </nav>
    <main class="container">
        @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>

</html>