@if ($locomotive->image)
  <img src="{{ asset('storage/'.$locomotive->image) }}" class="img-fluid d-block mx-auto mb-3" alt="{{ $locomotive->name }}">
@endif

@if ($locomotive->characteristics)
  <ul>
    @foreach (explode("\n", $locomotive->characteristics) as $line)
      <li>{!! strip_tags($line, '<strong><a>') !!}</li>
    @endforeach
  </ul>
@endif

@if ($locomotive->production_start)
  <p>Год начала выпуска: {{ $locomotive->production_start->format('Y') }}</p>
@endif

@if ($locomotive->details)
  <p>{!! strip_tags($locomotive->details, '<a>') !!}</p>
@endif