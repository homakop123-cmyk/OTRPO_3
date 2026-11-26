@extends('layouts.app')

@section('content')
    <h1>{{ $locomotive->name }}</h1>

    <div class="bg-white border rounded p-4 mb-4">
      @include('locomotives.details')

      <button type="button" class="btn btn-primary btn-download">Загрузить</button>
      <a href="{{ route('locomotives.index') }}" class="btn btn-secondary">Назад</a>
    </div>
@endsection
