@extends('layouts.app')
@section('title', '404 · Страница не найдена')
@section('content')
<h1>404 · Страница не найдена</h1>
<p>Запрошенный путь /{{ request()->path() }}</p>
<a href="{{ route('catalog.index') }}">К расписанию</a>
@endsection
