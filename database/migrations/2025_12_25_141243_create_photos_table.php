<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('photos', function (Blueprint $table) {
            $table->id();
            $table->string('image_path');      // Where the file lives in storage/app/public
            $table->text('ai_caption')->nullable(); // The funny text
            $table->string('verdict')->default('nice'); // 'naughty', 'nice', 'chaos'
            $table->string('photographer')->nullable(); // 'Admin', 'Mom', etc.
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('photos');
    }
};
