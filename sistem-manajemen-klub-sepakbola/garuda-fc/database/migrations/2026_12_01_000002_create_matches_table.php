<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('matches')) {
            return;
        }

        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->string('opponent');
            $table->date('match_date');
            $table->unsignedTinyInteger('goals_for')->nullable();
            $table->unsignedTinyInteger('goals_against')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
