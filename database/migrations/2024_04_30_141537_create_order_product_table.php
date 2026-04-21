<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderProductTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('SET NULL');
            $table->unsignedBigInteger('product_id')->nullable();
            $table->float('price');
            $table->integer('quantity');
            $table->float('total');
            $table->string('image');
            $table->string('is_variant')->nullable();
            $table->string('variant')->nullable();
            $table->string('shipping_name')->nullable();
            $table->float('shipping_price')->nullable();
            $table->string('product_name')->nullable();
            $table->longText('product_detail')->nullable();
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
        Schema::dropIfExists('order_product');
    }
}
