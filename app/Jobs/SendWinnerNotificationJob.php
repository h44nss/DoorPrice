<?php
// app/Jobs/SendWinnerNotificationJob.php

namespace App\Jobs;

use App\Mail\WinnerNotification;
use App\Models\Winner;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendWinnerNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $winner;

    public function __construct(Winner $winner)
    {
        $this->winner = $winner;
    }

    public function handle()
    {
        if ($this->winner->participant->email) {
            Mail::to($this->winner->participant->email)
                ->send(new WinnerNotification($this->winner));
        }
    }
}
