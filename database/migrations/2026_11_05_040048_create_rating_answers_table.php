<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('respondent_id')->constrained()->cascadeOnDelete();
            $table->foreignId('provider_id')->constrained()->cascadeOnDelete();
            $table->foreignId('criterion_id')->constrained('criteria')->cascadeOnDelete();
            $table->unsignedTinyInteger('value');
            $table->timestamps();

            // Penamaan index disingkat agar tidak melebihi batas panjang karakter pada beberapa versi database
            $table->unique(['respondent_id', 'provider_id', 'criterion_id'], 'rating_answers_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rating_answers');
    }
};