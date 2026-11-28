<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropForeign(['ven_id_ciente']);
            $table->renameColumn('ven_id_ciente', 'ven_id_cliente');
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->foreign('ven_id_cliente')
                ->references('cli_id_cliente')
                ->on('clientes')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropForeign(['ven_id_cliente']);
            $table->renameColumn('ven_id_cliente', 'ven_id_ciente');
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->foreign('ven_id_ciente')
                ->references('cli_id_cliente')
                ->on('clientes')
                ->cascadeOnDelete();
        });
    }
};
