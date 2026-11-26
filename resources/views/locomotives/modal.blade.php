<div class="modal-header">
  <h2 class="modal-title fs-5">{{ $locomotive->name }}</h2>
  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Закрыть"></button>
</div>
<div class="modal-body">
  @include('locomotives.details')
</div>
<div class="modal-footer">
  <small class="text-body-secondary me-auto">Чтобы переключить локомотив, нажмите стрелку ← или →</small>
  <a href="{{ route('locomotives.show', $locomotive) }}" class="btn btn-outline-primary">Отдельная страница</a>
  <button type="button" class="btn btn-primary btn-download">Загрузить</button>
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
</div>