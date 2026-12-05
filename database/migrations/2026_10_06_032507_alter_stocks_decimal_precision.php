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

    Schema::table('stocks', function (Blueprint $table) {
        $table->decimal('opening_stock', 15, 4)->change();
        $table->decimal('closing_stock', 15, 4)->change();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('stocks', function (Blueprint $table) {
        $table->decimal('opening_stock', 15, 2)->change();
        $table->decimal('closing_stock', 15, 2)->change();
    });
    }
};
