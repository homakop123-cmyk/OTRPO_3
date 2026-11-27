@extends('layouts.app')

@section('content')
    <h1>Локомотивы пользователя {{ $user->username }}</h1>

    <p><a href="{{ route('users.index') }}">Все пользователи</a></p>

    @if ($locomotives->isEmpty())
      <p>У пользователя пока нет локомотивов.</p>
    @endif

    @include('locomotives.list')
@endsection
