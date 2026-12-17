<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * El N.º físico que se le pone a cada unidad de tóner, cargado a mano al instalarla. Opcional (los registros de
     * antes quedan sin número) y único entre todos los registros.
     */
    public function up(): void
    {
        Schema::table('toner_utilizaciones', function (Blueprint $table) {
            $table->unsignedInteger('numero')->nullable()->unique()->after('toner_id');
        });
    }

    public function down(): void
    {
        Schema::table('toner_utilizaciones', function (Blueprint $table) {
            $table->dropUnique(['numero']);
            $table->dropColumn('numero');
        });
    }
};
