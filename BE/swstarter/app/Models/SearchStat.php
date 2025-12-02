<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchStat extends Model
{
    protected $fillable = [
        'search_term',
        'response_time_ms'
    ];
}