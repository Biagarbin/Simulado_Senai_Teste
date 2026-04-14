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
        Schema::create('movimentação__estoques', function (Blueprint $table) {
            $table->integer("id_movimentacao");
            $table->integer("id_produto");
            $table->string("tipo_movimentacao");
            $table->integer("quantidade");
            $table->date("data_movimentacao");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentação__estoques');
    }
};
