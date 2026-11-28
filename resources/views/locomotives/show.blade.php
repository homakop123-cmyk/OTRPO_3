@extends('layouts.app')

@section('content')
    <h1>{{ $locomotive->name }}</h1>

    <div class="bg-white border rounded p-4 mb-4">
      @include('locomotives.details')

      <button type="button" class="btn btn-primary btn-download">Загрузить</button>
      <a href="{{ route('locomotives.index') }}" class="btn btn-secondary">Назад</a>
    </div>

    <h2 class="fs-4">Комментарии ({{ $comments->count() }})</h2>

    @auth
      <form action="{{ route('comments.store', $locomotive) }}" method="POST" class="needs-validation mb-4" novalidate>
        @csrf
        <div class="mb-3">
          <label for="body" class="form-label">Ваш комментарий</label>
          <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="3" maxlength="1000" required>{{ old('body') }}</textarea>
          <div class="invalid-feedback">@error('body') {{ $message }} @else Введите комментарий. @enderror</div>
        </div>
        <button type="submit" class="btn btn-primary">Добавить комментарий</button>
      </form>
    @else
      <p><a href="{{ route('login') }}">Войдите</a>, чтобы оставить комментарий.</p>
    @endauth

    <ul class="list-group mb-4">
      @foreach ($comments as $comment)
        @php($isFriend = auth()->check() && auth()->user()->friends->contains($comment->user))
        <li class="list-group-item @if ($isFriend) list-group-item-warning @endif">
          @if ($isFriend)
            <i class="fa-solid fa-user-group me-1" title="Друг"></i>
          @endif
          <strong>{{ $comment->user->username }}</strong>
          <small class="text-body-secondary">{{ $comment->created_at->format('d.m.Y H:i') }}</small>
          <div>{{ $comment->body }}</div>
        </li>
      @endforeach
    </ul>
@endsection
