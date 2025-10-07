<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->date('date');
            $table->string('author')->nullable();
            $table->string('category');
            $table->text('description'); // short summary/excerpt
            $table->string('image')->nullable(); // path or URL
            $table->string('image_source')->nullable(); // credit/source
            $table->longText('content'); // HTML content
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
