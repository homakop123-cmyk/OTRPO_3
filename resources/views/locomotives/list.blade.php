<!-- Сетка Bootstrap: колонки 1 (xs), 2 (sm), 3 (lg), 5 (xxxl); отступы растут на md, xl, xxl -->
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxxl-5 g-2 g-md-3 g-xl-4 g-xxl-5 cards">

  @foreach ($locomotives as $locomotive)
    <!-- Карточка -->
    <div class="col">
      <div class="card h-100">
        <div class="card-media">
          @if ($locomotive->image)
            <img src="{{ asset('storage/'.$locomotive->image) }}" class="card-img-top img-fluid" alt="{{ $locomotive->name }}">
          @endif
          <span class="badge">{{ $locomotive->type }}</span>
        </div>
        <div class="card-body d-flex flex-column">
          <h2 class="card-title">{{ $locomotive->name }}</h2>
          <p class="card-text">{{ $locomotive->description }}</p>
          @if ($locomotive->user)
            <p class="card-text"><small>Автор:
              @auth
                <a href="{{ route('users.show', $locomotive->user) }}">{{ $locomotive->user->username }}</a>
              @else
                {{ $locomotive->user->username }}
              @endauth
            </small></p>
          @endif
          <div class="d-flex flex-wrap gap-2 mt-auto mx-3">
            @if ($locomotive->trashed())
              <span class="text-danger align-self-center">Удалён</span>
              @can('restore-locomotive')
                <form action="{{ route('locomotives.restore', $locomotive) }}" method="POST">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn btn-primary">Восстановить</button>
                </form>
              @endcan
              @can('force-delete-locomotive', $locomotive)
                <form action="{{ route('locomotives.force-delete', $locomotive) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger">Удалить навсегда</button>
                </form>
              @endcan
            @else
              <a href="{{ route('locomotives.show', $locomotive) }}" class="btn btn-primary btn-details">Подробнее</a>
              @can('update-locomotive', $locomotive)
                <a href="{{ route('locomotives.edit', $locomotive) }}" class="btn btn-secondary">Изменить</a>
              @endcan
              @can('delete-locomotive', $locomotive)
                <form action="{{ route('locomotives.destroy', $locomotive) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger">Удалить</button>
                </form>
              @endcan
            @endif
          </div>
        </div>
      </div>
    </div>
  @endforeach

</div>

<!-- Модальное окно: содержимое загружается из действия show -->
<div class="modal fade" id="details-modal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content"></div>
  </div>
</div>
