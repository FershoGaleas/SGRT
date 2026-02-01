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
        Schema::create('plan', function (Blueprint $table) {
            $table->id();
            $table->string('concatenate')->nullable();
            $table->string('deporte')->nullable();
            $table->string('program')->nullable();
            $table->string('style')->nullable();
            $table->string('po')->nullable();
            $table->string('fam')->nullable();
            $table->string('comentarios')->nullable();
            $table->string('fill')->nullable();
            $table->string('type')->nullable();
            $table->string('ud')->nullable();
            $table->string('color1')->nullable();
            $table->string('comment_reprogramation')->nullable();
            $table->string('adjusted_promised_plotter')->nullable();
            $table->string('status')->nullable();
            $table->string('adjusted_wk')->nullable();
            $table->string('promised_wk')->nullable();
            $table->string('crd')->nullable();
            $table->string('adjusted_promised_sublimated')->nullable();
            $table->string('line')->nullable();
            $table->string('wk')->nullable();
            $table->string('cantidad_piezas')->nullable();
            $table->string('ogac')->nullable();
            $table->string('combo')->nullable();
            $table->string('promised_date_plotter')->nullable();
            $table->string('promised_date_sublimated')->nullable();
            $table->string('customer_season')->nullable();
            $table->string('priority_adh_plotter')->nullable();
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
        Schema::dropIfExists('plan');
    }
};
