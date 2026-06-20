<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = \App\Models\Event::latest()->get();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'required|string',
        ]);

        \App\Models\Event::create($validated);
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dibuat');
    }

    public function edit($id)
    {
        $event = \App\Models\Event::findOrFail($id);
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'date' => 'required|date',
            'description' => 'required|string',
        ]);

        $event = \App\Models\Event::findOrFail($id);
        $event->update($validated);
        
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diupdate');
    }

    public function destroy($id)
    {
        $event = \App\Models\Event::findOrFail($id);
        $event->delete();
        
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil dihapus');
    }
}
