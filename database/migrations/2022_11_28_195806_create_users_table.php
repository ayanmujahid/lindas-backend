<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100); // Reduced size
            $table->string('email', 150)->unique(); // Reduced size
            $table->bigInteger('role_id')->index();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('username', 100)->nullable(); // Reduced size
            $table->string('password');
            $table->string('first_name', 255)->nullable();
            $table->string('last_name', 255)->nullable();
            $table->string('legal_business_name', 255)->nullable();
            $table->string('dba_name', 255)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('address_optional', 255)->nullable();
            $table->string('country', 255)->nullable();
            $table->string('state', 255)->nullable();
            $table->string('city', 255)->nullable();
            $table->string('zip', 255)->nullable();
            $table->string('how_do_here_about_us', 255)->nullable();
            $table->string('ref_by_sale_rep', 255)->nullable();
            $table->string('business_license_no', 255)->nullable();
            $table->string('otp_vape_license_no', 255)->nullable();
            $table->string('federal_ein_no', 255)->nullable();
            $table->string('driving_license_no', 255)->nullable();
            $table->string('bank_name', 255)->nullable();
            $table->string('remember_token')->nullable();
            $table->timestamps();
        });
        DB::insert('insert into users (name,email,password,role_id) values (?,?,?,?)', ['Super Admin','admin@project.com',Hash::make('12345678'),1]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('users');
    }
}
