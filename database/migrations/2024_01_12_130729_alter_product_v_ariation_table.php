<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProductVAriationTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_variations', function($table) {
            $table->string('part_number')->nullable();
            $table->text('description')->nullable();
            $table->text('images')->nullable();
            $table->text('other_description')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_variations', function($table) {
            $table->dropColumn('part_number');
            $table->dropColumn('description');
            $table->dropColumn('images');
            $table->dropColumn('other_description');
        });
    }
}
