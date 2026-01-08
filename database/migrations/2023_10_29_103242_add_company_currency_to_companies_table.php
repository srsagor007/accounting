<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyCurrencyToCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('company_address_two')->nullable();
            $table->string('company_address_three')->nullable();
            $table->string('financial_start_month')->nullable();
            $table->date('booking_start_date')->nullable();
            $table->string('registration_no')->nullable();
            $table->string('home_currency')->nullable();
            $table->integer('no_of_decimal_places')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            //
        });
    }
}
