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

        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('detalle');
            $table->string('unidad_medida');
            $table->integer('valor');
            $table->timestamps();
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
            $table->string('adjunto');
            //Llaves foraneas
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();
            //Referencias llaves foraneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });

        Schema::create('consulta', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_consulta');
            $table->text('detalle');
            $table->date('fecha');
            $table->json('adjunto')->nullable();
            //Llaves foraneas
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('cotizacion_id')->nullable();

            $table->timestamps();
            //Referencias llaves foraneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('cotizacion_id')->references('id')->on('cotizacion')->onDelete('cascade');
        });

        Schema::create('respuesta', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_respuesta');
            $table->text('detalle');
            $table->date('fecha');
            $table->json('adjunto')->nullable();
            $table->boolean('visto')->default(false); // Campo para indicar si la respuesta ha sido vista
            //Llaves foraneas
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('consulta_id');
            $table->unsignedBigInteger('cotizacion_id')->nullable();

            $table->timestamps();
            //Referencias llaves foraneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('cotizacion_id')->references('id')->on('cotizacion')->onDelete('cascade');
            $table->foreign('consulta_id')->references('id')->on('consulta')->onDelete('cascade');
        });

        Schema::create('proyecto', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_proyecto');
            $table->text('detalle');
            $table->date('fecha_ini');
            $table->date('fecha_fin');
            $table->json('adjunto')->nullable();
            $table->text('observaciones');
            //Llaves foraneas
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('cotizacion_id');
            $table->unsignedBigInteger('fase_id');
            $table->unsignedBigInteger('ciudad_id');

            $table->timestamps();
            //Referencias llaves foraneas
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('cotizacion_id')->references('id')->on('cotizacion')->onDelete('cascade');
            $table->foreign('fase_id')->references('id')->on('fase')->onDelete('cascade');
            $table->foreign('ciudad_id')->references('id')->on('ciudad')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar las claves foráneas antes de las tablas
        Schema::table('respuesta', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['consulta_id']);
            $table->dropForeign(['cotizacion_id']);
        });

        Schema::table('consulta', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['cotizacion_id']);
        });

        Schema::table('cotizacion', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('proyecto', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['cotizacion_id']);
            $table->dropForeign(['fase_id']);
            $table->dropForeign(['ciudad_id']);
        });

        // Eliminar las tablas en el orden correcto
        Schema::dropIfExists('respuesta');
        Schema::dropIfExists('consulta');
        Schema::dropIfExists('cotizacion');
        Schema::dropIfExists('proyecto');
        Schema::dropIfExists('fase');
        Schema::dropIfExists('materiales');
        Schema::dropIfExists('mano_obra');
    }
};
