<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name', 100);
            $table->string('customer_email', 100);
            $table->string('school_name', 100);
            $table->integer('no_of_students');
            $table->integer('grade');
            $table->integer('no_of_teachers');
            $table->integer('confirmed')->default('1');
            $table->integer('meals')->default('1');
            $table->decimal('unit_cost', 10, 2);
            $table->longText('computers_required')->nullable();
            $table->integer('status')->default('1');
            $table->date('booking_date');
            $table->integer('package')->default('1');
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
        Schema::dropIfExists('bookings');
    }
};
