<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pc_consentimientos', function (Blueprint $table) {
            $table->id('id_consentimiento');

            $table->unsignedBigInteger('id_expediente');
            $table->unsignedBigInteger('id_paciente');

            $table->date('fecha_emision');

            $table->json('datos_paciente');
            $table->json('antecedentes');

            $table->text('procedimiento');
            $table->text('beneficios');
            $table->text('riesgos');
            $table->text('cuidados_posteriores');

            $table->boolean('autoriza_fotografias')->default(false);

            $table->unsignedBigInteger('creado_por')->nullable();

            $table->timestamps();

            $table->index('id_expediente');
            $table->index('id_paciente');
            $table->index('fecha_emision');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pc_consentimientos');
    }
};