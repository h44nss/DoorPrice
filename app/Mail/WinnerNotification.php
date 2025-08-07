<?php
// app/Mail/WinnerNotification.php

namespace App\Mail;

use App\Models\Winner;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WinnerNotification extends Mailable
{
    use SerializesModels;

    public $winner;
    public $event;
    public $draw;

    public function __construct(Winner $winner)
    {
        $this->winner = $winner;
        $this->event = $winner->draw->event;
        $this->draw = $winner->draw;
    }

    public function build()
    {
        return $this->subject('Selamat! Anda Menjadi Pemenang - ' . $this->event->name)
            ->view('emails.winner-notification')
            ->with([
                'winnerName' => $this->winner->participant->name,
                'eventName' => $this->event->name,
                'drawName' => $this->draw->name,
                'position' => $this->winner->position,
                'drawnAt' => $this->winner->drawn_at,
                'organizerName' => $this->event->organizer_name,
            ]);
    }
}
