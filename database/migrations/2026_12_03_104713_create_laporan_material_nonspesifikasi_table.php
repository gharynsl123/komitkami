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
        Schema::create('laporan_material_nonspesifikasi', function (Blueprint $table) {
            $table->id();
            $table->string('no_laporan');
            $table->date('tanggal_inspeksi');
            $table->string('nama_inspektor');
            $table->string('departemen');
            $table->string('kategori_material');
            $table->string('nama_material');
            $table->string('kode_material');
            $table->string('nomor_bets_pabrik');
            $table->string('no_bets_pemasok');
            $table->string('ref_metode_inspeksi');
            $table->string('peralatan_inspeksi');
            $table->string('nama_pemasok');
            $table->string('no_surat_jalan');
            $table->string('jumlah_material');
            $table->string('jumlah_sampel');
            $table->string('jumlah_diluar_spek');
            $table->string('informasi_lainnya')->nullable();
            $table->string('tindakan')->nullable();
            $table->string('lampiran')->nullable();
            $table->enum('persetujuan', ['released', 'hold', 'rejected'])->default('hold');
            $table->string('pelapor');
            $table->string('catatan')->nullable();
            $table->string('kesimpulan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_material_nonspesifikasi');
    }
};
