<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

// What the moving preview on the website needs.
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('business')->nullable(); // the button, for example "Restaurant"
            $table->string('computer_picture')->nullable(); // the whole page on a computer
            $table->string('phone_picture')->nullable(); // the whole page on a phone
        });

        // The post you already have gets its pictures here.
        DB::table('posts')->where('slug', 'spice-route-kitchen')->update([
            'business' => 'Restaurant',
            'computer_picture' => '/images/spice-route-computer.webp',
            'phone_picture' => '/images/spice-route-phone.webp',
        ]);
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['business', 'computer_picture', 'phone_picture']);
        });
    }
};
