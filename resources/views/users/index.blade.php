@extends('layouts.app')

@section('content')
    <h1>Пользователи</h1>

    <div class="list-group mb-4">
      @foreach ($users as $user)
        <a href="{{ route('users.show', $user) }}" class="list-group-item list-group-item-action d-flex justify-content-between">
          <span>{{ $user->name }} ({{ $user->username }}) @if (auth()->user()->friends->contains($user)) — друг @endif</span>
          <span>Локомотивов: {{ $user->locomotives_count }}</span>
        </a>
      @endforeach
    </div>
@endsection
