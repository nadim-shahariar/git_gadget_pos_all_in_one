<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hr_employees', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('name');
            $table->string('designation')->nullable();
            $table->string('phone')->nullable();
            $table->date('join_date')->nullable();
            $table->decimal('salary', 22, 4)->default(0);
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        Schema::create('hr_attendance', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->unsignedInteger('employee_id')->index();
            $table->date('attendance_date');
            $table->string('status')->default('present');
            $table->text('note')->nullable();
            $table->timestamps();
            $table->unique(['employee_id', 'attendance_date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('hr_attendance');
        Schema::dropIfExists('hr_employees');
    }
};
