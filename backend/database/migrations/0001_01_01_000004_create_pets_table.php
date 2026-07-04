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
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->foreignId('type')->constrained('pet_types');
            $table->integer('level')->default(1);
            $table->boolean('sleep')->default(false);
            $table->integer('exp')->default(0);
            $table->integer('hunger')->default(100);
            $table->unsignedBigInteger('sleep_initiator_id')->nullable();
            $table->timestamps();
            $table->index('sleep', 'pet_sleep_idx');
            $table->index('sleep_initiator_id', 'pets_sleep_initiator_idx');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
