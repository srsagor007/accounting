<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sub_projects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('project_id')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('donor_id')->nullable();
            $table->unsignedBigInteger('theme_id')->nullable();
            $table->string('project_code')->nullable();
            $table->string('project_name')->nullable();
            $table->string('short_name')->nullable();
            $table->boolean('is_core_project')->default(false);
            $table->string('project_area')->nullable();
            $table->tinyInteger('currency_type')->nullable()->comment('1 - USD, 2 - BDT');
            $table->double('amount', 12, 2)->nullable();
            $table->tinyInteger('approval_type')->nullable()->nullable()->comment('0 - None, 1 - FD6 ,  2 - FD7 , 3 - FC1');
            $table->string('project_approval_authority')->nullable();
            $table->string('approval_ref_number')->nullable();
            $table->date('approval_date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreign('company_id')->references('id')->on('companies')->onDelete('restrict');
            $table->foreign('theme_id')->references('id')->on('themes')->onDelete('restrict');
            $table->foreign('donor_id')->references('id')->on('donors')->onDelete('restrict');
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
        Schema::dropIfExists('sub_projects');
    }
}
