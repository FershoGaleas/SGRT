<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reportes_extension', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporte_id')->nullable()->constrained('reportes')->onDelete('set null');
            $table->string('crd')->nullable();
            $table->string('color')->nullable();
            $table->string('adjusted_promised_plotter')->nullable();
            $table->string('combo')->nullable();
            $table->string('perfil')->nullable();
            $table->string('numero_lote_papel')->nullable();
            $table->integer('velocidad')->nullable();
            $table->decimal('metro_inicial')->nullable();
            $table->decimal('metro_final')->nullable();
            $table->string('maquina');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reportes_extension');
    }
};
