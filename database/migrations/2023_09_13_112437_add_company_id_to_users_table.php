<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyIdToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id');
            $table->unsignedInteger('updated_by')->nullable()->comment('Foreign Key: `users - id`');
            $table->string('father_name')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('national_id')->nullable();
            $table->string('permanent_address')->nullable();
            $table->unsignedBigInteger('job_status')->nullable();
            $table->string('joiningr_reference_no')->nullable();
            $table->unsignedBigInteger('employee_designation')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();
           
           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
}
