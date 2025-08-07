<?php
// app/Observers/WinnerObserver.php

namespace App\Observers;

use App\Jobs\SendWinnerNotificationJob;
use App\Models\Winner;

class WinnerObserver
{
    public function created(Winner $winner)
    {
        // Kirim email notifikasi ke pemenang
        if ($winner->participant->email) {
            SendWinnerNotificationJob::dispatch($winner);
        }
    }
}
