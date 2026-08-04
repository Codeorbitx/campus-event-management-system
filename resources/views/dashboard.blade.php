<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6 class="card-title">Total Events</h6>
                    <h2>{{ $totalEvents }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6 class="card-title">Total Students</h6>
                    <h2>{{ $totalStudents }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h6 class="card-title">Total Registrations</h6>
                    <h2>{{ $totalRegistrations }}</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <a href="/events" class="btn btn-primary">Manage Events</a>
            <a href="/events/create" class="btn btn-outline-primary">+ Add New Event</a>
        </div>
    </div>
</x-app-layout>