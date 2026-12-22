<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_customers', function (Blueprint $table) {
            $table->id();
            $table->string('no_serial_controller');
            $table->string('no_serial_motor');
            $table->string('nama_pembeli');
            $table->string('email');
            $table->string('no_hp');
            $table->string('foto_pemasangan');
            $table->string('foto_controller');
            $table->string('foto_motor');
            $table->date('tanggal_pembelian');
            $table->date('tanggal_pemasangan');
            $table->string('alamat');
            $table->integer('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_customers');
    }
};