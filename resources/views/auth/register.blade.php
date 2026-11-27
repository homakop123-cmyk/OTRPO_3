@extends('layouts.app')

@section('content')
    <h1>Регистрация</h1>

    <div class="row">
      <div class="col-md-6 col-lg-4">
        <form action="{{ route('register') }}" method="POST" class="needs-validation mb-4" novalidate>
          @csrf

          <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" maxlength="255" required>
            <div class="invalid-feedback">@error('name') {{ $message }} @else Введите имя. @enderror</div>
          </div>

          <div class="mb-3">
            <label for="username" class="form-label">Username (для ссылки на ваши локомотивы)</label>
            <input type="text" class="form-control @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" maxlength="255" required>
            <div class="invalid-feedback">@error('username') {{ $message }} @else Введите username. @enderror</div>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
            <div class="invalid-feedback">@error('email') {{ $message }} @else Введите email. @enderror</div>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
            <div class="invalid-feedback">@error('password') {{ $message }} @else Введите пароль. @enderror</div>
          </div>

          <div class="mb-3">
            <label for="password_confirmation" class="form-label">Повторите пароль</label>
            <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
            <div class="invalid-feedback">Повторите пароль.</div>
          </div>

          <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
          <a href="{{ route('login') }}" class="btn btn-secondary">Уже есть аккаунт</a>
        </form>
      </div>
    </div>
@endsection
