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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');
            $table->string('nomor_antrean');
            $table->foreignId('id_pengguna')->constrained('pengguna', 'id_pengguna');
            $table->string('nama_pemesan');
            $table->text('catatan')->nullable();
            $table->timestamp('waktu_pesan');
            $table->decimal('total_harga', 10, 2);
            $table->enum('status', ['Diterima', 'Diproses', 'Siap', 'Selesai', 'Dibatalkan']);
            $table->string('estimasi_selesai')->nullable();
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
        Schema::dropIfExists('pesanan');
    }
};
