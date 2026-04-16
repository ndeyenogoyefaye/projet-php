<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLivreurIdToCommandesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
  public function up()
{
    Schema::table('commandes', function (Blueprint $table) {
        $table->unsignedBigInteger('livreur_id')->nullable()->after('client_id');
    });
}

public function down()
{
    Schema::table('commandes', function (Blueprint $table) {
        $table->dropColumn('livreur_id');
    });
}
    /**
     * Reverse the migrations.
     *
     * @return void
     */
   
}
