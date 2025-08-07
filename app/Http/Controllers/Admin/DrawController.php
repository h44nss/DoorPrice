<?php
// app/Http/Controllers/Admin/DrawController.php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use App\Models\Draw;
use App\Models\Winner;
use Illuminate\Http\Request;

class DrawController extends BaseController
{
    protected $model = Draw::class;
    protected $resource = 'draw';
    protected $withRelations = ['winners', 'event'];
    
    protected $validationRules = [
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'winner_count' => 'required|integer|min:1',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // maksimal 2MB
        'event_id' => 'required|exists:events,id'
    ];

    public function index(...$params)
    {
        // Extract the event from params
        $event = $params[0] ?? null;
        
        if ($event) {
            $draws = $event->draws()
                ->withCount('winners')
                ->orderBy('created_at', 'desc')
                ->get();

            return view('admin.draws.index', compact('event', 'draws'));
        }
        
        // Fallback to base implementation
        return parent::index(...$params);
    }

    public function create(...$params)
    {
        // Extract the event from params
        $event = $params[0] ?? null;
        
        if ($event) {
            return view('admin.draws.create', compact('event'));
        }
        
        // Fallback to base implementation
        return parent::create(...$params);
    }

    public function store(Request $request, ...$params)
    {
        // Extract the event from params
        $event = $params[0] ?? null;
        
        if ($event) {
            $validated = $request->validate($this->validationRules);

            if ($request->hasFile('image')) {
                $validated['image'] = $request->file('image')->store('draw_images', 'public');
            }

            $validated['event_id'] = $event->id;

            Draw::create($validated);

            return redirect()->route('admin.draws.index', $event)
                ->with('success', 'Undian berhasil dibuat!');
        }
        
        // Fallback to base implementation
        return parent::store($request, ...$params);
    }

    public function show($id, ...$params)
    {
        // Extract the event from params
        $event = $params[0] ?? null;
        
        if ($event) {
            $draw = $this->model::with(['winners.participant'])->findOrFail($id);
            return view('admin.draws.show', compact('event', 'draw'));
        }
        
        // Fallback to base implementation
        return parent::show($id, ...$params);
    }

    public function execute(...$params)
    {
        // Extract the event and draw from params
        $event = $params[0] ?? null;
        $draw = $params[1] ?? null;
        
        if ($event && $draw) {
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

            return redirect()
                ->route('admin.draws.show', [$event, $draw])
                ->with('success', 'Undian berhasil dijalankan!');
        }
        
        // Fallback - this shouldn't happen with the current routes
        return abort(404);
    }

    public function winners(...$params)
    {
        // Extract the draw from params
        $draw = $params[0] ?? null;
        
        if ($draw) {
            $winners = $draw->winners()
                ->with('participant')
                ->orderBy('position')
                ->get();

            return response()->json([
                'status' => 'success',
                'data' => $winners
            ]);
        }
        
        // Fallback - this shouldn't happen with the current routes
        return abort(404);
    }

    protected function handleFileUploads(Request $request, array $validated)
    {
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('draw_images', 'public');
        }
        return $validated;
    }
}
