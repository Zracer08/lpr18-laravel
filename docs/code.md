# Листинги

## app/Http/Controllers/CatalogController.php

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private function flights(): array
    {
        return [
            ['id' => 1, 'code' => 'KC-0104', 'number' => 'KC104', 'airport' => 'Алматы',
                'departure_at' => '2027-01-11 10:30', 'seats' => 180, 'ticket_price' => 23500, 'is_international' => false],
            ['id' => 2, 'code' => 'DV-0723', 'number' => 'DV723', 'airport' => 'Астана',
                'departure_at' => '2027-01-12 11:30', 'seats' => 156, 'ticket_price' => 39000, 'is_international' => false],
            ['id' => 3, 'code' => 'FS-7012', 'number' => 'FS7012', 'airport' => 'Алматы',
                'departure_at' => '2027-01-13 12:30', 'seats' => 180, 'ticket_price' => 17850, 'is_international' => false],
            ['id' => 4, 'code' => 'KC-0923', 'number' => 'KC923', 'airport' => 'Шымкент',
                'departure_at' => '2027-01-14 13:30', 'seats' => 220, 'ticket_price' => 89950, 'is_international' => true],
            ['id' => 5, 'code' => 'DV-0815', 'number' => 'DV815', 'airport' => 'Астана',
                'departure_at' => '2027-01-15 14:30', 'seats' => 160, 'ticket_price' => 51500, 'is_international' => true],
        ];
    }

    public function index(Request $request, ?string $airport = null)
    {
        $flights = collect($this->flights());
        if ($airport !== null) {
            $flights = $flights->where('airport', $airport);
        }
        $q = $request->string('q')->trim()->toString();
        $sort = $request->query('sort', 'number');
        if (!in_array($sort, ['number', 'seats', 'ticket_price', 'departure_at'], true)) {
            $sort = 'number';
        }
        $flights = $flights->filter(fn ($f) => mb_stripos($f['number'], $q) !== false)->sortBy($sort);

        return view('catalog.index', compact('flights', 'airport', 'q', 'sort'));
    }

    public function byAirport(Request $request, ?string $airport = null)
    {
        if ($airport === null) {
            return view('catalog.airports', ['cities' => collect($this->flights())->pluck('airport')->unique()]);
        }

        return $this->index($request, $airport);
    }

    public function show(int $id)
    {
        $flight = collect($this->flights())->firstWhere('id', $id);
        abort_unless($flight, 404);

        return view('catalog.show', compact('flight'));
    }

    public function byCode(string $code)
    {
        $flight = collect($this->flights())->firstWhere('code', $code);
        abort_unless($flight, 404);

        return $this->show($flight['id']);
    }

    public function stats()
    {
        $prices = collect($this->flights())->pluck('ticket_price');

        return view('catalog.stats', compact('prices'));
    }
}
```

## app/Http/Controllers/Controller.php

```php
<?php

namespace App\Http\Controllers;

abstract class Controller
{

}
```

## app/Http/Controllers/PageController.php

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function feedbackForm()
    {
        return view('feedback');
    }

    public function feedbackSend(Request $request)
    {
        $data = $request->validate(['name' => 'nullable|string|max:80', 'message' => 'required|string|max:1000'],
            ['message.required' => 'Введите сообщение.', 'max' => 'Не более :max символов.']);
        $name = $data['name'] ?? 'Аноним';

        return to_route('feedback.form')->with('status', "Спасибо, {$name}! Сообщение получено: {$data['message']}");
    }
}
```

## config/lab.php

```php
<?php

return [
    'student' => env('LAB_STUDENT', 'Темирбек Ахат'),
    'slug' => env('LAB_SLUG', 'temirbek'),
    'group' => env('LAB_GROUP', 'П-24-68б'),
    'number' => (int) env('LAB_N', 18),
    'code' => env('LAB_CODE', '—'),
];
```

## resources/views/catalog/airports.blade.php

```php
@extends('layouts.app')
@section('title', 'Аэропорты')
@section('content')
<h1>Аэропорты</h1>
<div class="filters">
    @foreach($cities as $city)
        <a class="btn" href="{{ route('catalog.airport', $city) }}">{{ $city }}</a>
    @endforeach
</div>
@endsection
```

## resources/views/catalog/index.blade.php

```php
@extends('layouts.app')
@section('title', 'Каталог рейсов')
@section('content')
<h1>Каталог рейсов</h1>
@if($airport)<h2>Вылет из аэропорта · {{ $airport }}</h2>@endif
<form class="filters" method="get">
    <input name="q" value="{{ $q }}" placeholder="Номер рейса" aria-label="Номер">
    <select name="sort" aria-label="Сортировка">
        @foreach(['number'=>'По номеру','seats'=>'По местам','ticket_price'=>'По цене','departure_at'=>'По вылету'] as $key=>$label)
            <option value="{{ $key }}" @selected($key === $sort)>{{ $label }}</option>
        @endforeach
    </select>
    <button>Найти</button><a href="{{ route('catalog.index') }}">Все рейсы</a>
</form>
<div class="box"><table>
    <tr><th>Рейс</th><th>Код</th><th>Аэропорт</th><th>Вылет</th><th>Мест</th><th>Цена</th><th>Тип</th></tr>
    @forelse($flights as $f)
        <tr>
            <td><a href="{{ route('catalog.show', $f['id']) }}">{{ $f['number'] }}</a></td>
            <td><a href="{{ route('catalog.code', $f['code']) }}">{{ $f['code'] }}</a></td>
            <td><a href="{{ route('catalog.airport', $f['airport']) }}">{{ $f['airport'] }}</a></td>
            <td>{{ $f['departure_at'] }}</td><td>{{ $f['seats'] }}</td><td>{{ $f['ticket_price'] }} ₸</td>
            <td><span class="badge">{{ $f['is_international'] ? 'Международный' : 'Внутренний' }}</span></td>
        </tr>
    @empty
        <tr><td colspan="7">Ничего не найдено</td></tr>
    @endforelse
</table></div>
@endsection
```

## resources/views/catalog/show.blade.php

```php
@extends('layouts.app')
@section('title', 'Карточка рейса')
@section('content')
<h1>Карточка рейса</h1>
<div class="panel">
    <strong>Рейс {{ $flight['number'] }}</strong><span>ID {{ $flight['id'] }} · {{ $flight['code'] }}</span>
    <span>Аэропорт вылета</span><strong>{{ $flight['airport'] }}</strong>
    <span>Вылет</span><strong>{{ $flight['departure_at'] }}</strong>
    <span>Мест</span><strong>{{ $flight['seats'] }}</strong>
    <span>Стоимость билета</span><strong>{{ $flight['ticket_price'] }} ₸</strong>
    <span>Тип рейса</span><strong>{{ $flight['is_international'] ? 'Международный' : 'Внутренний' }}</strong>
    <a href="{{ route('catalog.index') }}">Вернуться в каталог</a>
</div>
@endsection
```

## resources/views/catalog/stats.blade.php

```php
@extends('layouts.app')
@section('title', 'Стоимость билетов')
@section('content')
<h1>Стоимость билетов</h1>
<div class="panel">
    <span>Всего рейсов</span><strong>{{ $prices->count() }}</strong>
    <span>Минимум</span><strong>{{ $prices->min() }} ₸</strong>
    <span>В среднем</span><strong>{{ $prices->avg() }} ₸</strong>
    <span>Максимум</span><strong>{{ $prices->max() }} ₸</strong>
</div>
@endsection
```

## resources/views/errors/404.blade.php

```php
@extends('layouts.app')
@section('title', '404 · Страница не найдена')
@section('content')
<h1>404 · Страница не найдена</h1>
<p>Запрошенный путь /{{ request()->path() }}</p>
<a href="{{ route('catalog.index') }}">К расписанию</a>
@endsection
```

## resources/views/feedback.blade.php

```php
@extends('layouts.app')
@section('title', 'Обратная связь')
@section('content')
<h1>Обратная связь</h1>
<form class="panel" method="post" action="{{ route('feedback.send') }}">
    @csrf
    <label class="wide">Имя<input name="name" value="{{ old('name') }}"></label>
    <label class="wide">Сообщение<textarea rows="4" name="message">{{ old('message') }}</textarea></label>
    @foreach($errors->all() as $error)<span class="error">{{ $error }}</span>@endforeach
    <div class="wide"><button>Отправить</button></div>
</form>
@endsection
```

## resources/views/layouts/app.blade.php

```php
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

```

## routes/web.php

```php
<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => to_route('catalog.index'));
Route::get('/hello/{name?}', fn (string $name = 'гость') => "Привет, {$name}!")
    ->where('name', '\p{L}+')->name('hello');

Route::prefix('catalog')->name('catalog.')->controller(CatalogController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/stats', 'stats')->name('stats');
    Route::get('/airport/{airport?}', 'byAirport')->name('airport');
    Route::get('/code/{code}', 'byCode')->where('code', '[A-Z]{2}-[0-9]{4}')->name('code');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
});

Route::get('/feedback', [PageController::class, 'feedbackForm'])->name('feedback.form');
Route::post('/feedback', [PageController::class, 'feedbackSend'])->name('feedback.send');
```
