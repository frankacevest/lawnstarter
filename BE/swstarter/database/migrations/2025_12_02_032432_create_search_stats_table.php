<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('USE swstarter');
        
        Schema::create('search_stats', function (Blueprint $table) {
            $table->id();
            $table->string('search_term');
            $table->float('response_time_ms');
            $table->timestamps();
            
            $table->index('search_term');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        DB::statement('USE swstarter');
        Schema::dropIfExists('search_stats');
    }
};