<?php

namespace App\Console\Commands;

use Domain\ActivityLog\Models\ActivityLog;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class CleanUpOldActivityLogs extends Command
{
    protected $signature = 'activity:cleanup';

    protected $description = 'Delete activity logs older than one month';

    public function handle(): void
    {
        $oneMonthAgo = Carbon::now()->subMonth();

        ActivityLog::query()->where('created_at', '<', $oneMonthAgo)->delete();

        $this->info('Old activity logs deleted successfully.');
    }
}
