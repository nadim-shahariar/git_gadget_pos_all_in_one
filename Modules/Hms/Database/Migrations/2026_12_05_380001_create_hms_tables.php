<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('hms_rooms', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('room_no');
            $table->string('room_type')->nullable();
            $table->decimal('rate', 22, 4)->default(0);
            $table->string('status')->default('available');
            $table->timestamps();
        });

        Schema::create('hms_bookings', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('business_id')->index();
            $table->string('booking_no');
            $table->string('guest_name');
            $table->string('mobile')->nullable();
            $table->unsignedInteger('room_id')->index();
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('nights')->default(1);
            $table->decimal('total', 22, 4)->default(0);
            $table->string('status')->default('booked');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('hms_bookings');
        Schema::dropIfExists('hms_rooms');
    }
};
