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
