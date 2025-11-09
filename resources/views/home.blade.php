@extends('layouts.app')

@section('title', 'Home')

@section('content')
  <div class="row">
    <div class="col-md-8">
      <h1 class="mb-3">Welcome</h1>
      <p class="lead">This project demonstrates Blade template inheritance, active menu highlighting and a shared footer.</p>

      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Project overview</h5>
          <p class="card-text">The repository contains a small website with a Home, Photos gallery and Contact page implemented using Laravel Blade templates.</p>
        </div>
      </div>

      <h4>Navigation</h4>
      <ul>
        <li><a href="{{ route('photos') }}">Photos gallery</a></li>
        <li><a href="{{ route('contact') }}">Contact information</a></li>
      </ul>
    </div>

    <div class="col-md-4">
      <div class="card">
        <img src="https://picsum.photos/seed/home/600/400" class="card-img-top" alt="Featured image">
        <div class="card-body">
          <p class="card-text">Illustrative image for the Home page.</p>
        </div>
      </div>
    </div>
  </div>
@endsection
