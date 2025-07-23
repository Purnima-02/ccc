<?php

namespace Domain\ActivityLog\Jobs;

use Domain\ActivityLog\Models\ActivityLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class LogUserActivity implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected array $logData;

    public function __construct(array $logData)
    {
        $this->logData = $logData;
    }

    public function handle(): void
    {
        try {
            ActivityLog::create($this->logData);
        } catch (\Exception $e) {
            Log::error('Failed to log user activity:', [
                'error' => $e->getMessage(),
                'logData' => $this->logData
            ]);
        }
    }
}
