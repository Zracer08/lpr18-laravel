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
