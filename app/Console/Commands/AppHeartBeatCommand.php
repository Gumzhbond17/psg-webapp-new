<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class AppHeartBeatCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:heartbeat';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send heartbeat and codebase status!';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $version = config('app.version');
        Log::withContext([
            'app' => 'worker',
            'version' => $version
        ]);
        Log::info(sprintf('Code version v%s', $version));

        // Logging the current time
        Log::info('Current time: ' . now()->toDateTimeString());

        $this->info(sprintf('Code version v%s', $version));
        $this->info('Current time: ' . now()->toDateTimeString());

        return 0;
    }
}
