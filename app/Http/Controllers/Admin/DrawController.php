<?php
// app/Http/Controllers/Admin/DrawController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Draw;
use App\Models\Winner;
use Illuminate\Http\Request;

class DrawController extends Controller
{
    public function index(Event $event)
    {
        $draws = $event->draws()
            ->withCount('winners')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.draws.index', compact('event', 'draws'));
    }

    public function create(Event $event)
    {
        return view('admin.draws.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'winner_count' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // maksimal 2MB
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('draw_images', 'public');
        }

        $draw = new Draw();
        $draw->name = $request->name;
        $draw->description = $request->description;
        $draw->winner_count = $request->winner_count;
        $draw->image = $imagePath; // simpan path
        $draw->event_id = $event->id;
        $draw->save();


        $validated['event_id'] = $event->id;


        return redirect()->route('admin.draws.index', $event)
            ->with('success', 'Undian berhasil dibuat!');
    }

    public function show(Event $event, Draw $draw)
    {
        $draw->load(['winners.participant']);
        return view('admin.draws.show', compact('event', 'draw'));
    }

    public function execute(Event $event, Draw $draw)
    {
        if ($draw->status === 'completed') {
            return back()->with('error', 'Undian sudah selesai.');
        }

        $alreadyDrawnCount = $draw->winners()->count();

        if ($alreadyDrawnCount >= $draw->winner_count) {
            $draw->update(['status' => 'completed']);
            return back()->with('error', 'Jumlah pemenang sudah lengkap.');
        }

        // Ambil peserta yang belum menang
        $eligibleParticipants = $event->participants()
            ->whereDoesntHave('winners', function ($query) use ($draw) {
                $query->where('draw_id', $draw->id);
            })
            ->inRandomOrder()
            ->first();

        if (!$eligibleParticipants) {
            return back()->with('error', 'Tidak ada peserta tersisa untuk diundi.');
        }

        // Simpan pemenang
        $draw->winners()->create([
            'participant_id' => $eligibleParticipants->id,
            'position' => $alreadyDrawnCount + 1,
            'drawn_at' => now(),
        ]);

        // Cek apakah undian sudah selesai
        if ($draw->winners()->count() >= $draw->winner_count) {
            $draw->update(['status' => 'completed']);
        }

        return back()->with('success', 'Pemenang berhasil ditambahkan.');
        return redirect()
            ->route('admin.draws.show', [$event, $draw])
            ->with('success', 'Undian berhasil dijalankan!');
    }
}
