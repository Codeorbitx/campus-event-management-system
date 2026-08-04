<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
public function index(Request $request)
{
    $query = Event::query();

    if ($request->has('search')) {
        $query->where('title', 'like', '%' . $request->search . '%')
              ->orWhere('category', 'like', '%' . $request->search . '%');
    }

    $events = $query->latest()->paginate(6);
    return view('events.index', ['events' => $events]);
}

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'event_date' => 'required|date',
            'venue' => 'required|string',
            'capacity' => 'required|integer',
            'banner_image' => 'nullable|image|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $request->file('banner_image')->store('events', 'public');
        }

        Event::create($data);

        return redirect('/events')->with('success', 'Event created successfully!');
    }

    public function show($id)
    {
        $event = Event::find($id);
        return view('events.show', ['event' => $event]);
    }

    public function edit($id)
    {
        $event = Event::find($id);
        return view('events.edit', ['event' => $event]);
    }

    public function update(Request $request, $id)
    {
        $event = Event::find($id);
        $event->update($request->all());

        return redirect('/events')->with('success', 'Event updated successfully!');
    }

    public function destroy($id)
    {
        Event::find($id)->delete();
        return redirect('/events')->with('success', 'Event deleted successfully!');
    }

    public function register($id)
    {
        $event = Event::find($id);

        $alreadyRegistered = $event->students()->where('user_id', auth()->id())->exists();

        if ($alreadyRegistered) {
            return redirect()->back()->with('error', 'You are already registered for this event!');
        }

        $event->students()->attach(auth()->id(), ['status' => 'registered']);

        return redirect()->back()->with('success', 'Successfully registered for the event!');
    }
}