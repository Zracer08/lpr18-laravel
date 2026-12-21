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
