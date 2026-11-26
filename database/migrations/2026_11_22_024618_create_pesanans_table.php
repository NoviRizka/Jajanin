<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('kode_pesanan')->unique();
            $table->unsignedInteger('total');
            $table->text('alamat_kirim');
            $table->string('no_hp');
            $table->text('catatan')->nullable();
            $table->string('metode_bayar')->default('cod');
            $table->string('status')->default('menunggu'); // menunggu, diproses, diantar, selesai, dibatalkan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};