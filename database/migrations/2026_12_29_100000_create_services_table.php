<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // used in links, like /services#websites
            $table->string('title');
            $table->text('text');
            $table->json('points'); // the short list beside the service
            $table->text('note')->nullable(); // shown beside the prices
            $table->string('message'); // what the WhatsApp message says
            $table->string('proof_text')->nullable();
            $table->string('proof_link')->nullable();
            $table->boolean('extra')->default(false); // only one line on the home page
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });

        Schema::create('prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedInteger('amount'); // in naira, without commas
            $table->boolean('is_from')->default(true); // shows "From" before the price
            $table->text('text');
            $table->unsignedInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prices');
        Schema::dropIfExists('services');
    }
};
