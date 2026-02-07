<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_modules_table.php
public function up()
{
    Schema::create('modules', function (Blueprint $table) {
        $table->id();
        $table->string('intitule');
        $table->unsignedBigInteger('semestre_id');
        $table->string('prof')->nullable();
        $table->unsignedSmallInteger('volume_horaire')->default(0);
        $table->timestamps();

        $table->foreign('semestre_id')
              ->references('id')
              ->on('semestres')
              ->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
