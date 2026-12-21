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
