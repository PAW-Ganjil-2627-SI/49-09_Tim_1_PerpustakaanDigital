<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('supplier')) {
        Schema::create('supplier', function (Blueprint $table) {
            $table->id('id_supplier');
            $table->string('nama_supplier', 100);
            $table->string('kontak_sales', 20)->nullable();
            $table->text('alamat')->nullable();
            $table->string('wilayah_asal', 100)->nullable();
        });
    }
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier');
    }
};
