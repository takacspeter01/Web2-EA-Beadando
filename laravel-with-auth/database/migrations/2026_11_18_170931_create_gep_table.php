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
        Schema::create('gep', function (Blueprint $table) {
    $table->id();
    $table->string('gyarto');
    $table->string('tipus');
    $table->string('kijelzo');
    $table->integer('memoria');
    $table->integer('merevlemez');
    $table->string('videovezerlo');
    $table->integer('ar');
    $table->integer('processzorid');
    $table->integer('oprendszerid');
    $table->integer('db');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gep');
    }
};
