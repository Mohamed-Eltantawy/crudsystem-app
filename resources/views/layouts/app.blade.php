<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'نظام شئون العاملين')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/">شئون العاملين</a>

        @auth
            <div class="navbar-nav me-auto">
                @if (auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('branches.index') }}">الفروع</a>
                    <a class="nav-link" href="{{ route('departments.index') }}">الأقسام</a>
                    <a class="nav-link" href="{{ route('job-titles.index') }}">الوظائف</a>
                    <a class="nav-link" href="{{ route('employees.index') }}">الموظفين</a>
                    <a class="nav-link" href="{{ route('salary-months.index') }}">شهور المرتبات</a>
                @else
                    <a class="nav-link" href="{{ route('editor.search') }}">المرتبات</a>
                @endif
            </div>

            <form action="{{ route('logout') }}" method="POST" class="d-flex align-items-center gap-2">
                @csrf
                <span class="text-white-50 small">{{ auth()->user()->name }}</span>
                <button class="btn btn-sm btn-outline-light">خروج</button>
            </form>
        @endauth
    </div>
</nav>

<div class="container py-4">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>
</body>
</html>