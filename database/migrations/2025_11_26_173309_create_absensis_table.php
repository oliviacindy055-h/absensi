<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained('karyawans')->cascadeOnDelete();
            $table->string('uid_kartu')->nullable();
            $table->timestamp('jam_masuk')->nullable();
            $table->timestamp('jam_istirahat')->nullable();
            $table->timestamp('jam_istirahat_masuk')->nullable();
            $table->timestamp('jam_keluar')->nullable();
            $table->integer('lembur')->nullable();
            $table->integer('telat_istirahat')->nullable();
            $table->foreignId('perangkat_id')->nullable()->constrained('prangkat_iots')->nullOnDelete();
            $table->string('jenis')->default('in');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
