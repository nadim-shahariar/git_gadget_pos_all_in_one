<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('ecommerce_links', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('title');
            $table->string('token', 64)->unique();
            $table->timestamps();
        });

        Schema::create('ecommerce_orders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('order_no');
            $table->string('customer_name');
            $table->string('mobile')->nullable();
            $table->text('address')->nullable();
            $table->string('product_name')->nullable();
            $table->decimal('qty', 22, 4)->default(1);
            $table->decimal('total', 22, 4)->default(0);
            $table->string('status')->default('new');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ecommerce_orders');
        Schema::dropIfExists('ecommerce_links');
    }
};
