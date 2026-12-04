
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
        Schema::create('produksis', function (Blueprint $table) {
            $table->id();

            $table->string('kode_produksi', 6)->unique(); // ubah ke kode
            $table->date('tanggal_produksi');
            $table->integer('jumlah_produksi');
            $table->string('shift');
            $table->string('status');
            $table->text('catatan_produksi')->nullable();
            $table->string('kode_produk'); // ubah ke kode
            $table->foreign('kode_produk')  // disini pembuatan id produk jadi fk agar jika ada data produk terhapus maka data produksi 
                    ->references('kode_produk')
                    ->on('produks')
                    ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produksis');
    }
};
