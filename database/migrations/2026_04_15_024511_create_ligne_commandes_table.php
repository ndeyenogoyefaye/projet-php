<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLigneCommandesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('ligne_commandes', function (Blueprint $table) {
        $table->id();
        $table->integer('quantite');
        $table->double('prixUnitaire');
        $table->double('sousTotal');
        $table->foreignId('commande_id')
              ->constrained('commandes')
              ->onDelete('cascade');
        $table->foreignId('produit_id')
              ->constrained('produits')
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
        Schema::dropIfExists('ligne_commandes');
    }
}
