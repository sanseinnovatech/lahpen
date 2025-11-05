<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('kecamatan', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->string('name'); // Nama kecamatan
            $table->unsignedBigInteger('kabupaten_kota_id'); // Relasi ke kabupaten_kota
            $table->timestamps(); // Created at & updated at timestamps

            // Foreign key constraint
            $table->foreign('kabupaten_kota_id')->references('id')->on('kabupaten_kota')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kecamatan');
    }
};
