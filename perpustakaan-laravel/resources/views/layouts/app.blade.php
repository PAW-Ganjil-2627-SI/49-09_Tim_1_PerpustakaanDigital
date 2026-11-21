<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Perpustakaan Digital')</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6fa;
            color: #263445;
        }

        /* Navbar */
        nav {
            background: #1e3a5f;
            color: white;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        nav h2 { margin: 0; font-size: 21px; }

        .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 17px;
        }

        .nav-links a, nav button {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links a:hover { color: #93c5fd; }
        nav form { margin: 0; }
        nav button { background: none; border: 0; cursor: pointer; }

        /* Layout */
        .container {
            width: 92%;
            max-width: 1250px;
            margin: 22px auto;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #0000000b;
        }

        h1 { margin: 0 0 6px; font-size: 26px; }
        p { color: #64748b; margin: 5px 0; }

        .header-content, .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        /* Buttons */
        .btn {
            display: inline-block;
            padding: 9px 14px;
            border: 0;
            border-radius: 7px;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            white-space: nowrap;
        }

        .btn-primary { background: #1e3a5f; color: white; }
        .btn-secondary { background: #e2e8f0; color: #334155; }
        .btn-edit { background: #dbeafe; color: #1d4ed8; }
        .btn-delete { background: #fee2e2; color: #b91c1c; }
        .btn:hover { opacity: .85; }

        /* Table */
        .table-wrapper { width: 100%; overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 14px;
        }

        th, td {
            padding: 14px 10px;
            border-bottom: 1px solid #e5e7eb;
            text-align: center;
            vertical-align: middle;
            overflow-wrap: break-word;
        }

        th {
            background: #1e3a5f;
            color: white;
            font-weight: 600;
        }

        th:first-child, td:first-child { width: 7%; }
        th:nth-child(2), td:nth-child(2) { width: 19%; }
        th:nth-child(3), td:nth-child(3) { width: 17%; }
        th:nth-child(4), td:nth-child(4) { width: 21%; }
        th:nth-child(5), td:nth-child(5) { width: 17%; }
        th:last-child, td:last-child { width: 19%; }

        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:hover { background: #eff6ff; }

        .action-buttons {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
        }

        .action-buttons form { margin: 0; }
        .action-buttons .btn { padding: 8px 11px; }

        /* Forms */
        .form-layout {
            display: grid;
            grid-template-columns: 180px 1fr;
            gap: 22px;
        }

        .form-intro {
            background: #eff6ff;
            padding: 16px;
            border-radius: 10px;
        }

        .form-icon { font-size: 27px; }
        .form-intro h2 { font-size: 18px; margin: 12px 0 6px; }
        .form-intro p { font-size: 13px; line-height: 1.5; }
        .form-content h2 { font-size: 19px; margin: 0 0 5px; }

        .input-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px 15px;
        }

        .form-group { margin-bottom: 6px; }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            padding: 9px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 13px;
        }

        .form-control:focus {
            outline: 2px solid #bfdbfe;
            border-color: #3b82f6;
        }

        textarea.form-control {
            height: 65px;
            min-height: 65px;
            resize: vertical;
        }

        .full-width { grid-column: 1 / -1; }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 9px;
            margin-top: 12px;
        }

        /* Notifications */
        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .alert-success { background: #dcfce7; color: #166534; }
        .alert-danger { background: #fee2e2; color: #991b1b; }
        .error-text { color: #dc2626; font-size: 12px; }

        /* Responsive */
        @media (max-width: 750px) {
            .form-layout, .input-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: auto; }
            .card { padding: 18px; }
            h1 { font-size: 22px; }
            table { min-width: 750px; }
        }
    </style>
</head>

<body>

<nav>
    <h2>Perpustakaan Digital</h2>

    <div class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>

        @auth
            <a href="{{ route('buku.placeholder') }}">Buku</a>
            <a href="{{ route('anggota.placeholder') }}">Anggota</a>
            <a href="{{ route('penerbit.index') }}">Penerbit</a>
            <a href="{{ route('supplier.index') }}">Supplier</a>

            <span>{{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}">Register</a>
        @endauth
    </div>
</nav>

<main class="container">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')

</main>

</body>
</html>