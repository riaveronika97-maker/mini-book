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
        Schema::create('slots', function (Blueprint $table) {
            $table->id();
            $table->date('date'); // e.g. "2026-12-01"
            $table->string('start_time'); // e.g. "08:00"
            $table->string('end_time'); // e.g. "09:00"
            $table->foreignId('tariff_category_id')->constrained('tariff_categories')->onDelete('cascade');
            $table->string('status')->default('available'); // available, booked, maintenance
            $table->timestamps();

            // Mencegah duplikasi slot pada tanggal dan jam yang sama secara atomik
            $table->unique(['date', 'start_time']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('slots');
    }
};
