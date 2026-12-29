<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique(); // the end of the link, like /work/spice-route-kitchen
            $table->string('title');
            $table->string('label'); // for example "Demo website"
            $table->date('date');
            $table->text('summary');
            $table->longText('body'); // written in Markdown
            $table->string('picture')->nullable();
            $table->string('picture_text')->nullable();
            $table->string('link')->nullable();
            $table->string('link_text')->nullable();
            $table->boolean('published')->default(false); // visitors only see published posts
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
