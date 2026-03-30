<!doctype html>
<html lang="lt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Draudimas</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e0f2fe, #f8fafc);
            min-height: 100vh;
            color: #1f2937;
        }

        .navbar-custom {
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .brand-title {
            font-weight: bold;
            color: #0f172a !important;
        }

        .page-wrapper {
            padding: 30px 15px;
        }

        .main-card {
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 20px;
            padding: 28px 24px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.10);
        }

        .page-title {
            margin-bottom: 24px;
            text-align: center;
            font-size: 30px;
            color: #0f172a;
            font-weight: bold;
        }

        .btn-main {
            background: linear-gradient(135deg, #0284c7, #0369a1);
            border: none;
            color: white;
            border-radius: 12px;
            padding: 10px 18px;
            font-weight: bold;
            text-decoration: none;
            display: inline-block;
        }

        .btn-main:hover {
            color: white;
            opacity: 0.95;
        }

        .btn-warning-custom {
            background: #f59e0b;
            border: none;
            color: white;
            border-radius: 10px;
            padding: 8px 14px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-danger-custom {
            background: #dc2626;
            border: none;
            color: white;
            border-radius: 10px;
            padding: 8px 14px;
        }

        .btn-secondary-custom {
            background: #64748b;
            border: none;
            color: white;
            border-radius: 10px;
            padding: 8px 14px;
            text-decoration: none;
            display: inline-block;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .custom-table th,
        .custom-table td {
            padding: 14px 12px;
            border: 1px solid #dbeafe;
            text-align: center;
            vertical-align: middle;
        }

        .custom-table th {
            background: #e0f2fe;
            color: #0f172a;
        }

        .custom-table tr:nth-child(even) {
            background: #f8fafc;
        }

        .form-control {
            border-radius: 12px !important;
            padding: 12px 14px !important;
        }

        .form-label {
            font-weight: bold;
            margin-bottom: 8px;
        }

        .info-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 18px;
            margin-bottom: 18px;
        }

        @media (max-width: 640px) {
            .main-card {
                padding: 22px 16px;
                border-radius: 16px;
            }

            .page-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md navbar-light navbar-custom">
    <div class="container">
        <a class="navbar-brand brand-title" href="{{ route('owners.index') }}">
            Draudimas
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#appNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="appNavbar">
            <ul class="navbar-nav ms-auto">
                @guest
                    @if (Route::has('login'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Prisijungti</a>
                        </li>
                    @endif

                    @if (Route::has('register'))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Registruotis</a>
                        </li>
                    @endif
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('owners.index') }}">Savininkai</a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link">{{ Auth::user()->name }}</span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link"
                           href="{{ route('logout') }}"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Atsijungti
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<div class="page-wrapper">
    <div class="main-card">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</div>
</body>
</html>
