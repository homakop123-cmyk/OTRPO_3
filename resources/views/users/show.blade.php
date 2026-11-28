@extends('layouts.app')

@section('content')
    <h1>Локомотивы пользователя {{ $user->username }}</h1>

    <p><a href="{{ route('users.index') }}">Все пользователи</a></p>

    @if (auth()->id() !== $user->id)
      @if (auth()->user()->friends->contains($user))
        <form action="{{ route('friends.destroy', $user) }}" method="POST" class="mb-3">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-secondary">Убрать из друзей</button>
        </form>
      @else
        <form action="{{ route('friends.store', $user) }}" method="POST" class="mb-3">
          @csrf
          <button type="submit" class="btn btn-primary">Добавить в друзья</button>
        </form>
      @endif
    @endif

    <p>Друзья:
      @forelse ($user->friends as $friend)
        <a href="{{ route('users.show', $friend) }}">{{ $friend->username }}</a>@if (! $loop->last),@endif
      @empty
        нет
      @endforelse
    </p>
    
    @if ($locomotives->isEmpty())
      <p>У пользователя пока нет локомотивов.</p>
    @endif

    @include('locomotives.list')
@endsection
