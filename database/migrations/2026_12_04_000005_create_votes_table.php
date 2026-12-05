<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reply_id')->constrained()->cascadeOnDelete();
            $table->tinyInteger('value'); // +1 ou -1
            $table->timestamps();

            // Un seul vote par utilisateur et par réponse.
            $table->unique(['user_id', 'reply_id']);
        });

        // La valeur ne peut être que -1 ou +1.
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE votes ADD CONSTRAINT votes_value_check CHECK (`value` IN (-1, 1))');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
    }
};