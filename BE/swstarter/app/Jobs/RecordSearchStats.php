<?php

namespace App\Jobs;

use App\Models\SearchStat;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RecordSearchStats implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        private string $searchTerm,
        private float $responseTimeMs
    ) {}

    public function handle(): void
    {
        SearchStat::create([
            'search_term' => $this->searchTerm,
            'response_time_ms' => $this->responseTimeMs,
        ]);
    }
}