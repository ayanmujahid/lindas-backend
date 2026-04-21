<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateCouponsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('coupon_code', 191)->unique();
            $table->string('type', 191)->default('percentage');
            $table->integer('discount');
            $table->integer('limit')->nullable();
            $table->date('expairy')->nullable();
            $table->integer('status')->default(1);
            $table->timestamps();
        });

        DB::insert('insert into coupons (coupon_code, discount) values (?, ?), (?, ?)', ['SK10', 10, 'SK20', 20]);
        // DB::insert('insert into coupons (coupon_code, discount) values (?, ?)', ['SK20', 20]);
        // DB::insert('insert into coupons (coupon_code, discount) values (?, ?)', ['SK35', 35]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('coupons');
    }
}
