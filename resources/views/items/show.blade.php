@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h3 class="mb-0">{{ $item->name }}</h3>
                    <div class="text-muted">UUID: {{ $item->uuid }}</div>
                </div>
                <div class="text-end">
                    <a href="/" class="btn btn-outline-secondary me-2">Back</a>
                    <a href="{{ route('items.edit', $item) }}" class="btn btn-outline-primary me-2">Edit</a>
                    <form method="POST" action="{{ route('items.web.destroy', $item) }}" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </div>
            </div>

            <dl class="row">
                <dt class="col-sm-3">Code</dt>
                <dd class="col-sm-9">{{ $item->code }}</dd>

                <dt class="col-sm-3">Status</dt>
                <dd class="col-sm-9">{{ ucfirst($item->status) }}</dd>

                <dt class="col-sm-3">Description</dt>
                <dd class="col-sm-9">{{ $item->description }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
