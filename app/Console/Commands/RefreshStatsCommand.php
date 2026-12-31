<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class RefreshStatsCommand extends Command
{
    protected $signature = 'kikonews:refresh-stats';
    protected $description = 'Refresh cached homepage counters (Redis, kikonews: prefix)';

    public function handle(): int
    {
        Cache::forget('kikonews:stats');
        $this->info('Stats cache refreshed.');
        return self::SUCCESS;
    }
}
