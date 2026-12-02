<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личные заявки</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 0 15px; }
        nav { display: flex; gap: 15px; align-items: center; padding-bottom: 12px; border-bottom: 1px solid #ccc; margin-bottom: 20px; }
        .user { margin-left: auto; color: #555; }
        .error { color: #c00; font-size: 14px; }
        .card { border: 1px solid #ddd; padding: 12px; margin-bottom: 10px; border-radius: 4px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input, textarea { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        button { margin-top: 12px; padding: 8px 16px; cursor: pointer; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('tickets.index') }}">Мои заявки</a>
        <a href="{{ route('tickets.create') }}">Создать заявку</a>
        <a href="{{ route('dashboard') }}">Dashboard (Аккаунт / Выход)</a>
        @auth
            <span class="user">{{ auth()->user()->name }}</span>
        @endauth
    </nav>

    @yield('content')
</body>
</html>
