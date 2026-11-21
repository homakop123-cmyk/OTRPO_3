@extends('layouts.app')

@section('content')
    <h1>Изменить локомотив</h1>

    <form action="{{ route('locomotives.update', $locomotive) }}" method="POST" enctype="multipart/form-data" class="needs-validation mb-4" novalidate>
      @csrf
      @method('PUT')
      @include('locomotives.form')

      <div class="mt-4">
        <button type="submit" class="btn btn-primary">Сохранить</button>
        <a href="{{ route('locomotives.index') }}" class="btn btn-secondary">Отмена</a>
      </div>
    </form>
@endsection
