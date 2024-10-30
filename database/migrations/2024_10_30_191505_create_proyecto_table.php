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
        Schema::create('fase', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->timestamps();
        });

        Schema::create('observaciones', function (Blueprint $table) {
            $table->id();
            $table->string('detalle');
            $table->timestamps();
        });

        Schema::create('unidades_medida', function (Blueprint $table) {
            $table->id();
            $table->string('detalle');
            $table->timestamps();
        });
        
        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('detalle');
            $table->integer('valor');
            //Llave foranea
            $table->unsignedBigInteger('unidades_medida_id');
            
            $table->timestamps();
            //Referencias llave foranea
            $table->foreign('unidades_medida_id')->references('id')->on('unidades_medida')->onDelete('cascade');
        });

        Schema::create('mano_obra', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('detalle');
            $table->integer('valor');
            $table->timestamps();
        });

        Schema::create('cotizacion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_cotizacion');
            $table->text('detalle');
            $table->date('fecha');
            $table->string('adjunto')->nullable();
            //Llaves foraneas
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('materiales_id');
            $table->unsignedBigInteger('mano_obra_id');

            $table->timestamps();
            //Referencias llaves foraneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('materiales_id')->references('id')->on('materiales')->onDelete('cascade');
            $table->foreign('mano_obra_id')->references('id')->on('mano_obra')->onDelete('cascade');
        });

        Schema::create('consulta', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_consulta');
            $table->text('detalle');
            $table->date('fecha');
            $table->string('adjunto')->nullable();
            //Llaves foraneas
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('cotizacion_id')->nullable();
           
            $table->timestamps();
            //Referencias llaves foraneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('cotizacion_id')->references('id')->on('cotizacion')->onDelete('cascade');
        });

        Schema::create('proyecto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_proyecto');
            $table->text('detalle');
            $table->date('fecha_ini');
            $table->date('fecha_fin');
            //Llaves foraneas
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('cotizacion_id');
            $table->unsignedBigInteger('fase_id');
            $table->unsignedBigInteger('ciudad_id');
            $table->unsignedBigInteger('observaciones_id');
            
            $table->timestamps();
            //Referencias llaves foraneas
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
        Schema::dropIfExists('consulta');
        Schema::dropIfExists('cotizacion');
        Schema::dropIfExists('fase');
        Schema::dropIfExists('materiales');
        Schema::dropIfExists('observaciones');
        Schema::dropIfExists('unidades_medida');
        Schema::dropIfExists('mano_obra');
    }
};

