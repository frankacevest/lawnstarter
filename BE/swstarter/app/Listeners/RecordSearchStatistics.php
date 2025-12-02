<?php

namespace App\Listeners;

use App\Events\SearchPerformed;
use App\Jobs\RecordSearchStats;

class RecordSearchStatistics
{
    public function handle(SearchPerformed $event): void
    {
        RecordSearchStats::dispatch(
            $event->searchTerm,
            $event->responseTimeMs
        );
    }
}