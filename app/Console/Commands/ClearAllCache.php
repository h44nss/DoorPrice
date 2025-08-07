<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class ClearAllCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear all application caches';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Clearing all caches...');

        // Clear application cache
        Artisan::call('cache:clear');
        $this->info('✓ Application cache cleared!');

        // Clear route cache
        Artisan::call('route:clear');
        $this->info('✓ Route cache cleared!');

        // Clear config cache
        Artisan::call('config:clear');
        $this->info('✓ Config cache cleared!');

        // Clear view cache
        Artisan::call('view:clear');
        $this->info('✓ View cache cleared!');

        // Clear compiled services and packages
        Artisan::call('clear-compiled');
        $this->info('✓ Compiled services and packages cleared!');

        $this->info('All caches cleared successfully!');
    }
}