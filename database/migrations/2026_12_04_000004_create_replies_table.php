<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('thread_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('body');
            $table->boolean('is_best')->default(false);

            // Colonne calculée : contient thread_id si la réponse est la meilleure, sinon NULL.
            // L'index UNIQUE interdit donc deux meilleures réponses pour le même sujet.
            // (MySQL accepte plusieurs NULL dans un index unique.)
            $table->unsignedBigInteger('best_of_thread_id')
                ->nullable()
                ->virtualAs('CASE WHEN is_best = 1 THEN thread_id ELSE NULL END')
                ->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('replies');
    }
};
