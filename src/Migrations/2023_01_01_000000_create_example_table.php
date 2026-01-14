<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Tabla planos
        Schema::create('planos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('imagen_url')->nullable();
            $table->timestamp('fecha_creacion');
            $table->boolean('es_predeterminado')->default(false);
            $table->timestamps();
        });

        // Tabla zonas
        Schema::create('zonas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->nullable();
            $table->json('coordenadas');
            $table->string('numero_local')->nullable();
            $table->decimal('importe', 10, 2)->default(0);
            $table->string('estado')->default('libre');
            $table->string('alquilada_a')->nullable();
            $table->timestamp('alquilada_fecha')->nullable();
            $table->unsignedBigInteger('reserva_alquilada_id')->nullable();
            $table->unsignedBigInteger('plano_id')->default(1);
            $table->foreign('plano_id')->references('id')->on('planos');
            $table->timestamps();
        });

        // Tabla reservas
        Schema::create('reservas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('zona_id');
            $table->string('nombre_cliente');
            $table->date('fecha');
            $table->date('fecha_expiracion')->nullable();
            $table->boolean('confirmado')->default(false);
            $table->foreign('zona_id')->references('id')->on('zonas');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reservas');
        Schema::dropIfExists('zonas');
        Schema::dropIfExists('planos');
    }
};