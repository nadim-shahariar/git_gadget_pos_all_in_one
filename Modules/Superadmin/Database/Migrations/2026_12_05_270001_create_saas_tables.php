<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('saas_packages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->decimal('price', 22, 4)->default(0);
            $table->unsignedInteger('duration_days')->default(30);
            $table->unsignedInteger('max_locations')->default(1);
            $table->text('features')->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });

        Schema::create('saas_subscriptions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->unsignedInteger('package_id')->index();
            $table->date('starts_at');
            $table->date('ends_at');
            $table->string('status')->default('active');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('saas_subscriptions');
        Schema::dropIfExists('saas_packages');
    }
};
