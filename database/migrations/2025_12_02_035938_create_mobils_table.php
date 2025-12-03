<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mobils', function (Blueprint $table) {
            $table->id();
            $table->string('merk', 100);
            $table->string('model', 100);
            $table->year('tahun');
            $table->string('warna', 50);
            $table->decimal('harga', 15, 2);
            $table->string('tipe_bahan_bakar', 20);
            $table->integer('kapasitas_mesin');
            $table->integer('jumlah_tempat_duduk');
            $table->string('transmisi', 20);
            $table->integer('kilometer');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->string('nomor_plat', 15)->nullable()->unique();
            $table->string('nomor_rangka', 50)->nullable()->unique();
            $table->string('nomor_mesin', 50)->nullable()->unique();
            $table->boolean('tersedia')->default(true);
            $table->timestamp('tanggal_masuk')->useCurrent();
            $table->timestamps();

            // Index untuk performa
            $table->index(['merk', 'model']);
            $table->index('tahun');
            $table->index('harga');
            $table->index('tersedia');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mobils');
    }
};