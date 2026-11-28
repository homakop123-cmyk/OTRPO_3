<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Локомотивы</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

  <!-- Шапка сайта (Navbar) -->
  <nav class="navbar header">
    <div class="container header-inner">
      <a class="navbar-brand logo-group" href="{{ route('locomotives.index') }}">
        <div class="logo">Л</div>
        <span class="site-name">Локопедия</span>
      </a>
      <ul class="navbar-nav flex-row align-items-center gap-2">
        @auth
          <li class="nav-item">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Пользователи</a>
          </li>
          <li class="nav-item">
            <a href="{{ route('feed') }}" class="btn btn-secondary">Лента</a>
          </li>
          <li class="nav-item">
            <a href="{{ route('users.show', auth()->user()) }}" class="btn btn-secondary">{{ auth()->user()->username }}</a>
          </li>
          <li class="nav-item">
            <a href="{{ route('locomotives.create') }}" class="btn btn-primary">Добавить локомотив</a>
          </li>
          <li class="nav-item">
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-secondary">Выйти</button>
            </form>
          </li>
        @else
          <li class="nav-item">
            <a href="{{ route('login') }}" class="btn btn-secondary">Войти</a>
          </li>
          <li class="nav-item">
            <a href="{{ route('register') }}" class="btn btn-primary">Регистрация</a>
          </li>
        @endauth
      </ul>
    </div>
  </nav>

  <div class="container">
    @if (session('status'))
      <div class="alert alert-success mt-3" role="alert">{{ session('status') }}</div>
    @endif

    @yield('content')
  </div>

  <footer class="footer">
    <div class="container footer-inner">
      <span class="author">Налобин Александр Валерьевич</span>
      <div class="socials">
        <a href="#" aria-label="LinkedIn">in</a>
        <a href="#" aria-label="Facebook">f</a>
        <a href="#" aria-label="Twitter">t</a>
      </div>
    </div>
  </footer>

  <!-- Toast -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="download-toast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
      <div class="toast-header">
        <i class="fa-solid fa-spinner me-2"></i>
        <strong class="me-auto">Загрузка</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Закрыть"></button>
      </div>
      <div class="toast-body">На текущий момент этот функционал недоступен.</div>
    </div>
  </div>

  <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
