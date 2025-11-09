@extends('layouts.app')

@section('title', 'Photos')

@section('content')
  <h1 class="mb-3">Photos</h1>
  <p class="text-muted">A small gallery of placeholder images.</p>

  <div class="row">
    @foreach(range(1,9) as $i)
      <div class="col-sm-6 col-md-4 mb-3">
        <div class="card h-100">
          <img src="https://picsum.photos/seed/photos{{ $i }}/600/400" class="card-img-top" alt="Image {{ $i }}">
          <div class="card-body">
            <h6 class="card-title">Image {{ $i }}</h6>
            <p class="card-text">Sample caption for image {{ $i }}.</p>
          </div>
        </div>
      </div>
    @endforeach
  </div>
@endsection
