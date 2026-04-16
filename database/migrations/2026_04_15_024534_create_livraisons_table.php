<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLivraisonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('livraisons', function (Blueprint $table) {
        $table->id();
        $table->integer('idSuivi');
        $table->dateTime('heureDepart');
        $table->string('etape');
        $table->foreignId('livreur_id')
              ->constrained('livreurs')
              ->onDelete('cascade');
        $table->foreignId('commande_id')
              ->constrained('commandes')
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
        Schema::dropIfExists('livraisons');
    }
}
