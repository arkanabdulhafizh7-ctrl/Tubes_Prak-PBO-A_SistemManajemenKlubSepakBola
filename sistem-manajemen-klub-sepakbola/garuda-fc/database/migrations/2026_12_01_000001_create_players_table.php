<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('players')) {
            return;
        }

        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedTinyInteger('age');
            $table->string('position', 2);
            $table->unsignedTinyInteger('shirt_number')->unique();
            $table->unsignedBigInteger('base_salary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
