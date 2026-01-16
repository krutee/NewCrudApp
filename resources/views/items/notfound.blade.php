@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Item not found</h3>
            <p class="card-text">We couldn't find an item with UUID <strong>{{ $uuid }}</strong>.</p>
            <a href="/" class="btn btn-secondary">Back to list</a>
        </div>
    </div>
</div>
@endsection
