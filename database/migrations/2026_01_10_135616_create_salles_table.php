<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('salles', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->integer('capacite');
        $table->enum('type', ['cours', 'td', 'tp']);
        $table->boolean('disponible')->default(1);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salles');
    }
};
