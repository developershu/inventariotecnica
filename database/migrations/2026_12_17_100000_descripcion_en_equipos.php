<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /** Una descripción opcional del equipo (por ahora la cargan las PC y los servidores). */
    public function up(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->string('descripcion', 500)->nullable()->after('ubicacion_fisica');
        });
    }

    public function down(): void
    {
        Schema::table('equipos', fn (Blueprint $table) => $table->dropColumn('descripcion'));
    }
};
