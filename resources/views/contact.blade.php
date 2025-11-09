@extends('layouts.app')

@section('title', 'Contact')

@section('content')
  <h1 class="mb-3">Contact</h1>

  <div class="row">
    <div class="col-md-6">
      <div class="card mb-3">
        <div class="card-body">
          <h5 class="card-title">Contact Information</h5>
          <p class="card-text mb-1"><strong>Email:</strong> contact@example.com</p>
          <p class="card-text mb-1"><strong>Phone:</strong> +52 998 000 0000</p>
          <p class="card-text mb-0"><strong>Office:</strong> Puerto Cancún, Mexico</p>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <form>
        <div class="form-group">
          <label for="c_name">Name</label>
          <input id="c_name" class="form-control" placeholder="Your name" disabled>
        </div>
        <div class="form-group">
          <label for="c_msg">Message</label>
          <textarea id="c_msg" class="form-control" rows="5" placeholder="Message" disabled></textarea>
        </div>
        <button type="button" class="btn btn-primary" disabled>Send</button>
      </form>
    </div>
  </div>
@endsection
