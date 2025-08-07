<?php
// app/Http/Controllers/Admin/ParticipantController.php

namespace App\Http\Controllers\Admin;

use App\Models\Event;
use App\Models\Participant;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ParticipantsImport;
use App\Exports\ParticipantsExport;

class ParticipantController extends BaseController
{
    protected $model = Participant::class;
    protected $resource = 'participant';
    protected $withRelations = ['event'];
    
    protected $validationRules = [
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:20',
        'company' => 'nullable|string|max:255',
        'notes' => 'nullable|string',
        'event_id' => 'required|exists:events,id'
    ];

    public function index(...$params)
    {
        // Extract the event from params
        $event = $params[0] ?? null;
        
        if ($event) {
            $participants = $event->participants()
                ->orderBy('name')
                ->paginate(15);

            return view('admin.participants.index', compact('event', 'participants'));
        }
        
        // Fallback to base implementation
        return parent::index(...$params);
    }

    public function create(...$params)
    {
        // Extract the event from params
        $event = $params[0] ?? null;
        
        if ($event) {
            return view('admin.participants.create', compact('event'));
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

            $event->participants()->create($validated);

            return redirect()->route('admin.participants.index', $event)
                ->with('success', 'Peserta berhasil ditambahkan!');
        }
        
        // Fallback to base implementation
        return parent::store($request, ...$params);
    }

    public function import(Request $request, ...$params)
    {
        // Extract the event from params
        $event = $params[0] ?? null;
        
        if ($event) {
            $request->validate([
                'file' => 'required|mimes:xlsx,xls,csv'
            ]);

            try {
                Excel::import(new ParticipantsImport($event->id), $request->file('file'));

                return redirect()->route('admin.participants.index', $event)
                    ->with('success', 'Data peserta berhasil diimport!');
            } catch (\Exception $e) {
                return redirect()->back()
                    ->with('error', 'Error importing file: ' . $e->getMessage());
            }
        }
        
        // Fallback - this shouldn't happen with the current routes
        return abort(404);
    }

    public function export(...$params)
    {
        // Extract the event from params
        $event = $params[0] ?? null;
        
        if ($event) {
            return Excel::download(
                new ParticipantsExport($event->id),
                'participants-' . $event->name . '.xlsx'
            );
        }
        
        // Fallback - this shouldn't happen with the current routes
        return abort(404);
    }

    public function destroy($id, ...$params)
    {
        // Extract the event from params
        $event = $params[0] ?? null;
        $participant = $this->model::findOrFail($id);
        
        if ($event && $participant) {
            $participant->delete();

            return redirect()->route('admin.participants.index', $event)
                ->with('success', 'Peserta berhasil dihapus!');
        }
        
        // Fallback to base implementation
        return parent::destroy($id, ...$params);
    }
}
