<?php
// app/Models/Event.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Event extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'event_date',
        'status',
        'organizer_name',
        'organizer_email',
        'image', // tambahkan field image
    ];

    protected $casts = [
        'event_date' => 'date'
    ];

    public function draws()
    {
        return $this->hasMany(Draw::class);
    }

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }
}
