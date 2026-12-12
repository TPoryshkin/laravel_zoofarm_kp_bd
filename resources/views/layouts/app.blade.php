<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Облік тварин') — Звіроферма</title>
    <link rel="stylesheet" href="/vendor/bootstrap/bootstrap.min.css">
    <link rel="stylesheet" href="/vendor/bootstrap-icons/bootstrap-icons.min.css">
    <style>
        body { background: #f4f6f3; }
        .navbar-brand i { color: #f0c36d; }
        .card-stat .display-6 { font-weight: 600; }
        .tree ul { list-style: none; padding-left: 1.4rem; border-left: 1px dashed #b8c4b0; margin-left: .4rem; }
        .tree > ul { border-left: 0; padding-left: 0; margin-left: 0; }
        .tree li { margin: .25rem 0; }
        table.table td, table.table th { vertical-align: middle; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#2f4a3a">
    <div class="container-fluid">
        <a class="navbar-brand" href="/"><i class="bi bi-house-heart-fill"></i> Звіроферма</a>
        @auth
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->is('animals*') ? 'active' : '' }}" href="/animals"><i class="bi bi-heart-pulse"></i> Тварини</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('taxa*') ? 'active' : '' }}" href="/taxa"><i class="bi bi-diagram-3"></i> Класифікатор</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('rooms*') ? 'active' : '' }}" href="/rooms"><i class="bi bi-building"></i> Приміщення</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('feeds*','receipts*','feedings*','suppliers*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown"><i class="bi bi-basket"></i> Корми</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/feeds">Залишки кормів</a></li>
                        <li><a class="dropdown-item" href="/receipts">Надходження</a></li>
                        <li><a class="dropdown-item" href="/feedings">Видача (годування)</a></li>
                        <li><a class="dropdown-item" href="/suppliers">Постачальники</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('work-*','employees*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown"><i class="bi bi-clipboard-check"></i> Догляд</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/work-logs">Журнал робіт</a></li>
                        <li><a class="dropdown-item" href="/work-types">Види робіт</a></li>
                        <li><a class="dropdown-item" href="/employees">Працівники</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->is('reports*') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown"><i class="bi bi-file-earmark-bar-graph"></i> Звіти</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/reports/purchases?days=7">Закупівлі на тиждень</a></li>
                        <li><a class="dropdown-item" href="/reports/purchases?days=30">Закупівлі на місяць</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/reports/works?days=7">Роботи на тиждень</a></li>
                        <li><a class="dropdown-item" href="/reports/works?days=30">Роботи на місяць</a></li>
                        <li><a class="dropdown-item" href="/reports/schedule?days=7">Графік робіт по тваринах</a></li>
                    </ul>
                </li>
                @can('admin')
                <li class="nav-item"><a class="nav-link {{ request()->is('users*') ? 'active' : '' }}" href="/users"><i class="bi bi-people"></i> Користувачі</a></li>
                @endcan
            </ul>
            <span class="navbar-text me-3 text-light"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }} <span class="badge bg-light text-dark">{{ \App\Models\User::ROLES[auth()->user()->role] }}</span></span>
            <form method="POST" action="/logout">@csrf<button class="btn btn-outline-light btn-sm">Вийти</button></form>
        </div>
        @endauth
    </div>
</nav>
<main class="container-fluid py-4 px-4">
    @include('partials.alerts')
    @yield('content')
</main>
<script src="/vendor/bootstrap/bootstrap.bundle.min.js"></script>
</body>
</html>
