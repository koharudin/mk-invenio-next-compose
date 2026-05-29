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
        Schema::create('records', function (Blueprint $table) {
            $table->id();

            $table->string('uuid')->unique();
            $table->string('title');
            $table->string('slug')->unique();

            $table->text('description')->nullable();

            $table->string('lembaga_penyimpanan')->nullable();
            $table->string('negara')->nullable();

            $table->string('kode_inventaris')->nullable()->index();

            $table->text('riwayat_naskah')->nullable();

            $table->string('aksara')->nullable();
            $table->string('bahasa')->nullable();

            $table->string('alat_tulis')->nullable();

            $table->text('deskripsi_fisik')->nullable();

            $table->text('referensi_katalog')->nullable();

            $table->text('akses_digital')->nullable();


            $table->string('penyalin')->nullable();
            $table->date('tanggal_penyalinan')->nullable();
            $table->string('tempat_penyalinan')->nullable();

            $table->integer('jumlah_halaman')->nullable();
            $table->string('ukuran_halaman')->nullable();

            $table->string('kondisi_naskah')->nullable();

            $table->json('metadata')->nullable();

            $table->string('thumbnail')->nullable();
            $table->string('file_pdf')->nullable();

            $table->enum('visibility', ['public', 'private'])
                ->default('public');


            $table->timestamps();

        });

        Schema::create('records_categories', function (Blueprint $table) {
            $table->id();
            $table->bigInteger("records_id");
            $table->bigInteger("kategori_record_id");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('records');
    }
};
