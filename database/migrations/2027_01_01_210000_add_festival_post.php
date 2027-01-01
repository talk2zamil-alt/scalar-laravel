<?php

use Database\Seeders\FestivalPostSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Adds the festival website to "Our work". Nothing else is changed.
return new class extends Migration
{
    public function up(): void
    {
        // An empty database gets the post from the seeders.
        if (DB::table('posts')->exists()) {
            (new FestivalPostSeeder)->run();
        }
    }
};
