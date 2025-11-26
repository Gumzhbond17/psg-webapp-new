<?php

namespace App\Jobs;


use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use App\Models\RefreshDataRequest;
use Carbon\Carbon;

class RefreshDataJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    protected $requestId;
    protected $isAdhoc;

    /**
     * Create a new job instance.
     */
    public function __construct($requestId, $isAdhoc = true)
    {
        $this->requestId = $requestId;
        $this->isAdhoc = $isAdhoc;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $jobRequest = RefreshDataRequest::find($this->requestId);

        if ($jobRequest) {
            // Update status to in_progress
            $jobRequest->update([
                'status' => 'in_progress',
                'started_at' => Carbon::now(),
            ]);
        }

        if ($this->isAdhoc) {
            // Log the adhoc request
            Log::info("Adhoc RefreshDataJob started...");
            $jobName = 'run_adhoc_data_pipeline';
        } else {
            // Log the scheduled request
            Log::info("Scheduled RefreshDataJob started...");
            $jobName = 'run_data_pipeline';
        }

        // Job logic (simulate work)
        Log::info("Executing RefreshDataJob...");
        
        if (PHP_OS_FAMILY === 'Windows') {
            // Code specific to Windows
            $scriptPath = base_path('../data-pipeline/src/pipeline/run_data_pipeline.bat');
            $commands = $scriptPath;
        } else {
            // Assume Unix-like operating system
            $scriptPath = base_path('../data-pipeline/src/pipeline/run_data_pipeline.sh');
            $commands = "bash $scriptPath";
        }

        Log::info("Script path: $scriptPath");

        // Check if the script exists
        if (!file_exists($scriptPath)) {
            // Throw an exception to mark the job as failed
            throw new \Exception("Script not found");
            return;
        }

        // Run the script
        $output = null;
        $returnCode = null;

        // Execute the script
        exec($commands, $output, $returnCode);

        // Check for success or error
        if ($returnCode !== 0) {
            // Throw an exception to mark the job as failed
            throw new \Exception("Script execution failed");
            return;
        }

        if ($jobRequest) {
            // Mark job as completed
            $jobRequest->update([
                'status' => 'completed',
                'ended_at' => Carbon::now(),
            ]);
        }

        Log::info("RefreshDataJob finished.");
    }

    /**
     * Handle job failure.
     */
    public function failed(\Throwable $exception)
    {
        $jobRequest = RefreshDataRequest::find($this->requestId);

        if ($jobRequest) {
            $jobRequest->update([
                'status' => 'failed',
                'ended_at' => Carbon::now(),
            ]);
        }

        Log::error("RefreshDataJob failed: " . $exception->getMessage());
    }
}
