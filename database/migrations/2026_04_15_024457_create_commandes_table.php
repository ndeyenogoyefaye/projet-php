<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommandesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
     public function up()
    {
        Schema::create('commandes', function (Blueprint $table) {
            $table->id();
            $table->dateTime('dateCommande');
            $table->string('adresseLivraison');
            $table->string('statut');
            $table->double('sousTotal');
            $table->foreignId('client_id')
                ->constrained('clients')
                ->onDelete('cascade');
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
        Schema::dropIfExists('commandes');
    }
}
