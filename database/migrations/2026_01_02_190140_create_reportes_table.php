<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->time('tiempo_inicial')->nullable();
            $table->time('tiempo_final')->nullable();
            $table->string('deporte')->nullable();
            $table->string('estilo')->nullable();
            $table->string('po')->nullable();
            $table->integer('cantidad_piezas')->nullable();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->onDelete('set null');
            $table->text('comentarios')->nullable();
            $table->string('revisador')->nullable();
            $table->decimal('duracion_minutos')->nullable();
            $table->date('fecha')->default(DB::raw('CURRENT_DATE'));
            $table->boolean('completado')->default(false);
            $table->string('bi_horario')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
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
        Schema::dropIfExists('reportes');
    }
};
