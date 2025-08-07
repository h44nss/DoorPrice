<?php
// app/Http/Controllers/Admin/EventController.php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends BaseController
{
    protected $model = Event::class;
    protected $resource = 'event';
    protected $withRelations = ['draws', 'participants'];
    
    protected $validationRules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'event_date' => 'required|date',
        'organizer_name' => 'required|string|max:255',
        'organizer_email' => 'required|email',
        'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // maksimal 2MB
        'status' => 'nullable|in:active,inactive,completed'
    ];

    public function index(...$params)
    {
        $events = $this->model::withCount(['draws', 'participants'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function show($id, ...$params)
    {
        $event = $this->model::with(['draws.winners.participant', 'participants'])->findOrFail($id);
        return view('admin.events.show', compact('event'));
    }

    public function update(Request $request, $id, ...$params)
    {
        $event = $this->model::findOrFail($id);
        
        // Validasi data
        $validated = $request->validate(array_merge($this->validationRules, [
            'status' => 'required|in:active,inactive,completed',
            'organizer_email' => 'required|email|max:255',
        ]));

        // Update data ke database
        $event->update($validated);

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui.');
    }

    protected function handleFileUploads(Request $request, array $validated)
    {
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('events', 'public');
        }
        return $validated;
    }
}
