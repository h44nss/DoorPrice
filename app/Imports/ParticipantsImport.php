<?php
// app/Imports/ParticipantsImport.php

namespace App\Imports;

use App\Models\Participant;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ParticipantsImport implements ToModel, WithHeadingRow, WithValidation
{
    protected $eventId;

    public function __construct($eventId)
    {
        $this->eventId = $eventId;
    }

    public function model(array $row)
    {
        return new Participant([
            'event_id'  => $this->eventId,
            'name'      => $row['nama'],           // Wajib gunakan "nama" dari Excel
            'email'     => $row['email'] ?? null,
            'phone'     => $row['telepon'] ?? null,
            'company'   => $row['perusahaan'] ?? null,
            'notes'     => $row['keterangan'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'nama'      => 'required|string|max:255',
            'email'     => 'nullable|email',
            'telepon'   => 'nullable|string|max:20',
            'perusahaan' => 'nullable|string|max:255',
            'keterangan' => 'nullable|string|max:255',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'nama.required' => 'Kolom Nama wajib diisi.',
            'email.email' => 'Format Email tidak valid.',
        ];
    }
}
