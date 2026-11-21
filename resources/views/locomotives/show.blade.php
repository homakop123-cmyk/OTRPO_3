@extends('layouts.app')

@section('content')
    <h1>{{ $locomotive->name }}</h1>

    <div class="bg-white border rounded p-4 mb-4">
      @if ($locomotive->image)
        <img src="{{ asset('storage/'.$locomotive->image) }}" class="img-fluid d-block mx-auto mb-3" alt="{{ $locomotive->name }}">
      @endif

      <p><span class="badge text-bg-primary">{{ $locomotive->type }}</span></p>

      @if ($locomotive->characteristics)
        <ul>
          @foreach (explode("\n", $locomotive->characteristics) as $line)
            <li>{{ $line }}</li>
          @endforeach
        </ul>
      @endif

      @if ($locomotive->production_start)
        <p>Год начала выпуска: {{ $locomotive->production_start->format('Y') }}</p>
      @endif

      <p>{{ $locomotive->details }}</p>

      <button type="button" class="btn btn-primary btn-download">Загрузить</button>
      <a href="{{ route('locomotives.index') }}" class="btn btn-secondary">Назад</a>
    </div>
@endsection
