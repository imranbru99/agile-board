<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agile_cards', function (Blueprint $table) {
            $table->id();
            $table->string('story');
            $table->string('column');
            $table->unsignedInteger('points')->default(0);
            $table->boolean('ready')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agile_cards');
    }
};
