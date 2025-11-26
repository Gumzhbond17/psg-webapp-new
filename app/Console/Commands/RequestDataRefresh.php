<?php

namespace App\Console\Commands;

use App\Jobs\RefreshDataJob;
use App\Models\RefreshDataRequest;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class RequestDataRefresh extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:request-data-refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Submit a job to request a data refresh';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $version = config('app.version');
        
        Log::withContext([
            'app' => 'AppWorker',
            'version' => $version
        ]);
        Log::info(sprintf('Code version v%s', $version));
        
        // Logging the current time
        Log::info('Current time: ' . now()->toDateTimeString());

        $this->info(sprintf('Code version v%s', $version));
        $this->info('Current time: ' . now()->toDateTimeString());

        // Check if there is any running job with status pending or in_progress
        $pendingJob = RefreshDataRequest::where('status', 'pending')->orWhere('status', 'in_progress')->first();
        if ($pendingJob) {
            $this->error('There is a pending job request. Please wait until it is completed.');
            return;
        }

        $jobRequest = RefreshDataRequest::create([
            'requested_by' => null,
        ]);

        // Dispatch the job and pass the job request ID
        RefreshDataJob::dispatch($jobRequest->id, false);

        $this->info('Job request created');
    }
}
