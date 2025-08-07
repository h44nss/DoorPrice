<?php
// app/Models/Winner.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Winner extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'draw_id',
        'participant_id',
        'position',
        'drawn_at'
    ];

    protected $casts = [
        'drawn_at' => 'datetime'
    ];

    public function draw()
    {
        return $this->belongsTo(Draw::class);
    }

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }
}
