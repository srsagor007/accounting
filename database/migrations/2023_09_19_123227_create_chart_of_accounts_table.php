<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChartOfAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('master_coa_id')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->double('credit_amount', 12, 2)->nullable();
            $table->double('debit_amount', 12, 2)->nullable();
            $table->double('opening_balance', 12, 2)->nullable();
            $table->date('opening_balance_date')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreign('master_coa_id')->references('id')->on('master_chart_of_accounts')->onDelete('restrict');
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('restrict');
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
        Schema::dropIfExists('chart_of_accounts');
    }
}
