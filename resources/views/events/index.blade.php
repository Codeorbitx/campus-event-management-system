@extends('layout')

@section('title', 'Events')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Campus Events & Workshops</h1>
        <a href="/events/create" class="btn btn-primary">+ Add New Event</a>
    </div>
    <form method="GET" action="/events" class="mb-4">
    <div class="input-group" style="max-width: 400px;">
        <input type="text" name="search" class="form-control" placeholder="Search by title or category..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-outline-primary">Search</button>
    </div>
</form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @foreach ($events as $event)
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                @if($event->banner_image)
                    <img src="{{ asset('storage/' . $event->banner_image) }}" class="card-img-top" style="height:180px; object-fit:cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $event->title }}</h5>
                    <span class="badge bg-{{ $event->status_badge }} mb-2">{{ ucfirst($event->status) }}</span><br>
                    <p class="card-text text-muted mb-1">📅 {{ $event->event_date }}</p>
                    <p class="card-text text-muted mb-1">📍 {{ $event->venue }}</p>
                    <a href="/events/{{ $event->id }}" class="btn btn-sm btn-outline-primary">View</a>
                    <a href="/events/{{ $event->id }}/edit" class="btn btn-sm btn-outline-secondary">Edit</a>
                    <form action="/events/{{ $event->id }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    {{ $events->links() }}
@endsection
