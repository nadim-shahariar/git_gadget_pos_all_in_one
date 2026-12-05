<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('manufacturing_recipes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('output_name');
            $table->decimal('output_qty', 22, 4)->default(1);
            $table->text('ingredients')->nullable();
            $table->text('note')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('manufacturing_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->unsignedInteger('recipe_id')->nullable()->index();
            $table->decimal('qty', 22, 4)->default(1);
            $table->string('status')->default('planned');
            $table->text('note')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->unsignedInteger('created_by')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('manufacturing_orders');
        Schema::dropIfExists('manufacturing_recipes');
    }
};
