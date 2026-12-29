<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pc_consentimientos', function (Blueprint $table) {
            $table->unsignedBigInteger('id_expediente')
                ->nullable()
                ->change();
        });
    }

    public function down(): void
    {
        // Se conserva nullable para no perder los consentimientos
        // que hayan sido generados antes de crear el expediente.
    }
};