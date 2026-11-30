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
        Schema::create('tariff_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Siang, Sore, Malam
            $table->string('slug')->unique(); // siang, sore, malam
            $table->string('start_time'); // e.g. "08:00"
            $table->string('end_time'); // e.g. "15:00"
            $table->decimal('regular_price', 10, 2); // e.g. 100000.00
            $table->decimal('student_price', 10, 2); // e.g. 80000.00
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
        Schema::dropIfExists('tariff_categories');
    }
};
