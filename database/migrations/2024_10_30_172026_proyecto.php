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
        Schema::create('proyecto',function(Blueprint $table){
            $table->id();
            $table->string('nombre_proyecto');
            $table->text('descricion');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            //Llaves foraneas
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('cotizacion_id');
            $table->unsignedBigInteger('fase_id');
            $table->unsignedBigInteger('ciudad_id');
            $table->unsignedBigInteger('observaciones_id');
            //para almacenar la ultima actualizacion
            $table->timestamps(); 
            //referencias llaves foraneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('cotizacion_id')->references('id')->on('cotizacion')->onDelete('cascade');
            $table->foreign('fase_id')->references('id')->on('fase')->onDelete('cascade');
            $table->foreign('ciudad_id')->references('id')->on('ciudad')->onDelete('cascade');
            $table->foreign('observaciones_id')->references('id')->on('observaciones')->onDelete('cascade');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyecto');
    }
};
