<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Служба заявок')</title>
    <style>
        body { font-family: sans-serif; max-width: 820px; margin: 20px auto; padding: 0 15px; line-height: 1.5; }
        nav { margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #ccc; }
        nav a { margin-right: 15px; }
        .card { border: 1px solid #ccc; padding: 12px; margin-bottom: 12px; border-radius: 4px; }
        .form-row { margin-bottom: 12px; }
        .form-row label { display: block; margin-bottom: 4px; font-weight: bold; }
        .form-row input, .form-row textarea, .form-row select { width: 100%; padding: 6px; box-sizing: border-box; }
        .error { color: #b91c1c; font-size: 14px; margin-top: 4px; }
    </style>
</head>
<body>
    <nav>
        <a href="{{ route('tickets.index') }}">Обращения</a>
        <a href="{{ route('tickets.create') }}">Создать</a>
        <a href="{{ route('about') }}">О сервисе</a>
    </nav>

    <main>
        @yield('content')
    </main>
</body>
</html>
