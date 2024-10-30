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
        Schema::create('cotizacion', function(Blueprint $table){
            $table->id();
            $table->string('nombre_cotizacion');
            $table->text('detalle');
            $table->date('fecha');
            $table->string('adjunto')->nullable();
            //Llaves foraneas
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('materiales_id')->nullable();
            $table->unsignedBigInteger('mano_obra_id')->nullable();
            
            $table->timestamps();
            //Referencias llaves foraneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('materiales_id')->references('id')->on('materiales')->onDelete('cascade');
            $table->foreign('mano_obra_id')->references('id')->on('mano_obra')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizacion');
    }
};
