@extends('layout')

@section('title', 'Edit Event')

@section('content')
    <h1 class="mb-4">Edit Event</h1>

    <div class="card" style="max-width: 600px;">
        <div class="card-body">
            <form action="/events/{{ $event->id }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Event Title</label>
                    <input type="text" name="title" value="{{ $event->title }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ $event->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <input type="text" name="category" value="{{ $event->category }}" class="form-control">
                </div>

                <div class="mb-3">
                    <label class="form-label">Event Date</label>
                    <input type="date" name="event_date" value="{{ $event->event_date }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Venue</label>
                    <input type="text" name="venue" value="{{ $event->venue }}" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Capacity</label>
                    <input type="number" name="capacity" value="{{ $event->capacity }}" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Update Event</button>
                <a href="/events" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
@endsection