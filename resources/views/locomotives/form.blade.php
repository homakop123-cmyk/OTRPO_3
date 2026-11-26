<div class="row g-3">
  <div class="col-md-6">
    <label for="name" class="form-label">Название</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $locomotive->name) }}" maxlength="255" required>
    <div class="invalid-feedback">@error('name') {{ $message }} @else Введите название. @enderror</div>
  </div>

  <div class="col-md-6">
    <label for="type" class="form-label">Тип (подпись на карточке)</label>
    <input type="text" class="form-control @error('type') is-invalid @enderror" id="type" name="type" value="{{ old('type', $locomotive->type) }}" maxlength="255" required>
    <div class="invalid-feedback">@error('type') {{ $message }} @else Введите тип. @enderror</div>
  </div>

  <div class="col-12">
    <label for="description" class="form-label">Описание (текст на карточке)</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" required>{{ old('description', $locomotive->description) }}</textarea>
    <div class="invalid-feedback">@error('description') {{ $message }} @else Введите описание. @enderror</div>
  </div>

  <div class="col-12">
    <label for="characteristics" class="form-label">Характеристики</label>
    <textarea class="form-control @error('characteristics') is-invalid @enderror" id="characteristics" name="characteristics" rows="4">{{ old('characteristics', $locomotive->characteristics) }}</textarea>
    <div class="form-text">Каждая характеристика с новой строки, например: &lt;strong&gt;Тип:&lt;/strong&gt; грузовой тепловоз. Для подсказки можно использовать ссылку &lt;a&gt; с data-bs-toggle="popover".</div>
      </div>

  <div class="col-12">
    <label for="details" class="form-label">Подробности</label>
    <textarea class="form-control @error('details') is-invalid @enderror" id="details" name="details" rows="4">{{ old('details', $locomotive->details) }}</textarea>
      </div>

  <div class="col-md-6">
    <label for="production_start" class="form-label">Дата начала выпуска</label>
    <input type="date" class="form-control @error('production_start') is-invalid @enderror" id="production_start" name="production_start" value="{{ old('production_start', $locomotive->production_start?->format('Y-m-d')) }}">
    <div class="invalid-feedback">@error('production_start') {{ $message }} @else Введите корректную дату. @enderror</div>
  </div>

  <div class="col-md-6">
    <label for="image" class="form-label">Изображение</label>
    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
    <div class="invalid-feedback">@error('image') {{ $message }} @else Выберите файл изображения. @enderror</div>
    @if ($locomotive->image)
      <img src="{{ asset('storage/'.$locomotive->image) }}" class="img-thumbnail mt-2" width="200" alt="{{ $locomotive->name }}">
    @endif
  </div>
</div>
