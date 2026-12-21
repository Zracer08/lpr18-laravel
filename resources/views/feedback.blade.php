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
