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
        Schema::create('rol', function(Blueprint $table){
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        Schema::create('ciudad', function(Blueprint $table){
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        Schema::create('fase', function(Blueprint $table){
            $table->id();
            $table->string('nombre');
            $table->text('detalle');
            $table->timestamps();
        });

        Schema::create('observaciones', function(Blueprint $table){
            $table->id();
            $table->text('detalle');
            $table->timestamps();
        });

        Schema::create('unidad_medida', function(Blueprint $table){
            $table->id();
            $table->string('detalle');
            $table->timestamps();
        });

        Schema::create('materiales', function(Blueprint $table){
            $table->id();
            $table->string('nombre');
            $table->text('detalle');
            $table->integer('valor');
            $table->unsignedBigInteger('unidad_medida_id');//Llaves foraneas
            $table->timestamps();
            //referencia llave foranea
            $table->foreign('unidad_medida_id')->references('id')->on('unidad_medida')->onDelete('cascade');
        });

        Schema::create('mano_obra', function(Blueprint $table){
            $table->id();
            $table->string('nombre');
            $table->text('detalle');
            $table->integer('valor');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rol');
        Schema::dropIfExists('ciudad');
        Schema::dropIfExists('fase');
        Schema::dropIfExists('observaciones');
        Schema::dropIfExists('unidad_medida');
        Schema::dropIfExists('materiales');
        Schema::dropIfExists('mano_obra');
    }
};
