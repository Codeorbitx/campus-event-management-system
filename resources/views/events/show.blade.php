@extends('layout')

@section('title', $event->title)

@section('content')
    <div class="card" style="max-width: 700px;">
        @if($event->banner_image)
            <img src="{{ asset('storage/' . $event->banner_image) }}" class="card-img-top" style="max-height:300px; object-fit:cover;">
        @endif
        <div class="card-body">
            <h1>{{ $event->title }}</h1>
            <p class="text-muted">{{ $event->category }}</p>
            <p>{{ $event->description }}</p>
            <hr>
            <p><strong>📅 Date:</strong> {{ $event->event_date }}</p>
            <p><strong>📍 Venue:</strong> {{ $event->venue }}</p>
            <p><strong>👥 Capacity:</strong> {{ $event->capacity }}</p>

            @auth
               @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-warning">{{ session('error') }}</div>
@endif

<form action="/events/{{ $event->id }}/register" method="POST" class="d-inline-block me-2">
    @csrf
    <button type="submit" class="btn btn-success">Register for this Event</button>
</form>
            @else
                <a href="/login" class="btn btn-outline-primary">Login to Register</a>
            @endauth

            <a href="/events" class="btn btn-secondary">Back to Events</a>
        </div>
    </div>
@endsection
