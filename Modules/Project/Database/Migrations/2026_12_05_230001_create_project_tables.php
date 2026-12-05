<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('name');
            $table->string('client')->nullable();
            $table->string('status')->default('active');
            $table->decimal('budget', 22, 4)->default(0);
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->text('note')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('project_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('project_id')->index();
            $table->string('title');
            $table->string('assigned_to')->nullable();
            $table->date('due_date')->nullable();
            $table->boolean('is_done')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('project_tasks');
        Schema::dropIfExists('projects');
    }
};
