<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCountriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->bigInteger('parent_id')->default(0);
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained();
            $table->string('product_name');
            $table->string('product_slug')->unique();
            $table->float('discount')->default(0);
            $table->float('price');
            $table->text('description');
            $table->tinyInteger('is_active')->default(1);
            $table->tinyInteger('is_discounted')->default(1);
            $table->tinyInteger('type')->default(1);//1=normal, 2 = editor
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
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
}
