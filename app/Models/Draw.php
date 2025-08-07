<?php
// app/Models/Draw.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Draw extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'slug',
        'description',
        'image',
        'winner_count',
        'status'
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function winners()
    {
        return $this->hasMany(Winner::class);
    }

    public function participants()
    {
        return $this->event->participants();
    }

    public function winnersWithParticipant()
    {
        return $this->winners()->with('participant')->orderBy('position');
    }
}
