@extends('layouts.app')

@section('content')
    <h1>Лента друзей</h1>

    @if ($locomotives->isEmpty())
      <p>В ленте пока пусто: добавьте друзей на странице пользователя.</p>
    @endif

    @include('locomotives.list')
@endsection
