<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->string('currency')->default('usd');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->float('sub_total');
            $table->float('total_amount');
            $table->integer('quantity');
            $table->string('payment_method');
            $table->enum('payment_status',['paid','unpaid'])->default('unpaid');
            $table->enum('status',['new','process','delivered','cancel'])->default('new');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('company')->nullable();
            $table->string('email');
            $table->string('ext')->nullable();
            $table->string('phone');
            $table->string('country');
            $table->string('city');
            $table->string('state');
            $table->string('post_code')->nullable();
            $table->text('address1');
            $table->string('post_code2')->nullable();
            $table->text('address2')->nullable();
            $table->string('resident_type')->nullable();
            $table->string('billing_post_code2')->nullable();
            $table->uuid('tracking_id');
            $table->string('payment_transaction_id')->nullable();
            $table->string('coupon_discount')->nullable();
            $table->string('coupon_code')->nullable();
            $table->float('shipping')->nullable();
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
        Schema::dropIfExists('orders');
    }
}
