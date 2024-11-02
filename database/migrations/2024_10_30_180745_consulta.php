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
        Schema::create('consulta', function(Blueprint $table){
            $table->id();
            $table->string('nombre_consulta');
            $table->text('detalle');
            $table->date('fecha');
            $table->string('adjunto')->nullable();
            //Llaves foraneas
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('cotizacion_id');
            $table->timestamps();
            //referencias llaves foraneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('cotizacion_id')->references('id')->on('cotizacion')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consulta');
    }
};
