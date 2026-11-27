@extends('layouts.app')

@section('content')
    <h1>Вход</h1>

    <div class="row">
      <div class="col-md-6 col-lg-4">
        <form action="{{ route('login') }}" method="POST" class="needs-validation mb-4" novalidate>
          @csrf

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
            <div class="invalid-feedback">@error('email') {{ $message }} @else Введите email. @enderror</div>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" class="form-control" id="password" name="password" required>
            <div class="invalid-feedback">Введите пароль.</div>
          </div>

          <div class="form-check mb-3">
            <input type="checkbox" class="form-check-input" id="remember" name="remember">
            <label for="remember" class="form-check-label">Запомнить меня</label>
          </div>

          <button type="submit" class="btn btn-primary">Войти</button>
          <a href="{{ route('register') }}" class="btn btn-secondary">Регистрация</a>
        </form>
      </div>
    </div>
@endsection
