<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · temirbek</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header><nav><strong>✈ &nbsp; TEMIRBEK AIR</strong><a href="{{ route('catalog.index') }}">Рейсы</a><a href="{{ route('catalog.airport') }}">Аэропорты</a><a href="{{ route('catalog.stats') }}">Статистика</a><a href="/feedback">Обратная связь</a></nav></header>
<main>
    @if(session('status'))<p role="status">{{ session('status') }}</p>@endif
    @yield('content')
</main>
<footer>{{ config('lab.student') }} · {{ config('lab.group') }} · N = {{ config('lab.number') }} · ЛПР 18 · {{ config('lab.code') }} · {{ now()->format('d.m.Y H:i:s') }}</footer>
</body>
</html>

