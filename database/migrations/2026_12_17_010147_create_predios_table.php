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
        Schema::create('predios', function (Blueprint $table) {
            $table->id();
            $table->string('identificacion')->unique();
            $table->string('propietario');
            $table->string('direccion');
            $table->string('area');
            $table->string('avaluo');
            
            $table->decimal('latitud1', 10,8);
            $table->decimal('longitud1', 11,8);

            $table->decimal('latitud2', 10,8);
            $table->decimal('longitud2', 11,8);

            $table->decimal('latitud3', 10,8);
            $table->decimal('longitud3', 11,8);

            $table->decimal('latitud4', 10,8);
            $table->decimal('longitud4', 11,8);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('predios');
    }
};
