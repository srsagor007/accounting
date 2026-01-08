<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoucherDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('voucher_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->unsignedBigInteger('credit_chart_of_accounts_id')->nullable();
            $table->unsignedBigInteger('debit_chart_of_accounts_id')->nullable();
            $table->double('credit_amount', 12, 2)->nullable();
            $table->double('debit_amount', 12, 2)->nullable();
            $table->string('particulars')->nullable();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->string('bank_branch_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->date('cheque_date')->nullable();
            $table->string('cheque_number')->nullable();
            $table->string('cheque_type')->nullable();
            $table->boolean('status_id')->nullable();
            $table->unsignedInteger('updated_by')->nullable();
            $table->unsignedBigInteger('voucher_master_id');

            $table->foreign('branch_id')->references('id')->on('branches')->onDelete('restrict');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('updated_by')->references('id')->on('users')->onDelete('restrict');
            $table->foreign('project_id')->references('id')->on('projects')->onDelete('restrict');
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('restrict');
            $table->foreign('credit_chart_of_accounts_id')->references('id')->on('master_chart_of_accounts')->onDelete('restrict');
            $table->foreign('debit_chart_of_accounts_id')->references('id')->on('master_chart_of_accounts')->onDelete('restrict');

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
        Schema::dropIfExists('voucher_details');
    }
}
