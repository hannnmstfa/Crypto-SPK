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
        Schema::create('crypto', function (Blueprint $table) {
               $table->id();
    $table->string('coin_id');
    $table->string('name');
    $table->string('symbol');
    $table->decimal('price', 20, 2);
    $table->unsignedBigInteger('market_cap');
    $table->unsignedBigInteger('volume');
    $table->unsignedBigInteger('ath');
    $table->unsignedBigInteger('atl');
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('crypto');
    }
};
