<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('repair_jobs', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('job_no')->nullable();
            $table->string('customer_name');
            $table->string('mobile')->nullable();
            $table->string('device');
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->string('serial_no')->nullable();
            $table->text('problem')->nullable();
            $table->string('status')->default('pending');
            $table->decimal('estimated_cost', 22, 4)->default(0);
            $table->decimal('final_cost', 22, 4)->default(0);
            $table->date('received_date')->nullable();
            $table->date('delivery_date')->nullable();
            $table->text('note')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('repair_jobs');
    }
};
