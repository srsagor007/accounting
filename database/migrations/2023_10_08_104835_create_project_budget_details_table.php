<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectBudgetDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_budget_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_budget_id');
            $table->unsignedBigInteger('chart_of_account_id');
            $table->double('amount', 12, 2)->nullable();
            $table->foreign('chart_of_account_id')->references('id')->on('master_chart_of_accounts')->onDelete('restrict');
            $table->foreign('project_budget_id')->references('id')->on('project_budgets')->onDelete('restrict');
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
        Schema::dropIfExists('project_budget_details');
    }
}
