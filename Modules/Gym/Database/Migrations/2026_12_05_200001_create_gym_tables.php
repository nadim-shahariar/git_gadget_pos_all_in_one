<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('gym_plans', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('name');
            $table->decimal('price', 22, 4)->default(0);
            $table->unsignedInteger('duration_days')->default(30);
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('gym_members', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('name');
            $table->string('mobile')->nullable();
            $table->unsignedInteger('gym_plan_id')->nullable()->index();
            $table->date('start_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('amount_paid', 22, 4)->default(0);
            $table->string('status')->default('active');
            $table->text('note')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('gym_members');
        Schema::dropIfExists('gym_plans');
    }
};
