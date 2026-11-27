@extends('layouts.app')

@section('content')
    <h1>Локомотивы</h1>

    @include('locomotives.list')
    
    <!-- Модальное окно: содержимое загружается из действия show -->
    <div class="modal fade" id="details-modal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content"></div>
      </div>
    </div>
@endsection
