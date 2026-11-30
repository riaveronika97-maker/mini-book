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
            $table->string('booking_code')->unique(); // Kode unik e.g. MB-20261130-XXXX
            $table->string('customer_name');
            $table->string('team_name')->nullable();
            $table->string('whatsapp');
            $table->boolean('is_student')->default(false); // Tarif pelajar / diskon 20%
            $table->decimal('total_amount', 10, 2); // Total biaya sewa
            $table->string('status')->default('Menunggu Verifikasi'); // Menunggu Verifikasi, Disetujui/Lunas, Ditolak, Batal
            $table->string('payment_proof')->nullable(); // Path bukti transfer
            $table->text('admin_notes')->nullable(); // Catatan admin jika ditolak/diverifikasi
            $table->timestamp('expires_at')->nullable(); // Batas waktu verifikasi 24 jam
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
