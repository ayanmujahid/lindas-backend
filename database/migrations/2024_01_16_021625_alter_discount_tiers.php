<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterDiscountTiers extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quantity_discounts_tiers', function($table) {
            $table->dropColumn('qty');
            $table->dropColumn('discount_percent');
            $table->text('tier_data')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quantity_discounts_tiers', function($table) {
            $table->dropColumn('tier_data');
        });
    }
}
