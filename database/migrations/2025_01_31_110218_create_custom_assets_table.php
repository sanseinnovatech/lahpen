<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('custom_assets', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'css' atau 'js'
            $table->string('path'); // Lokasi file
            $table->timestamps();
        });
    }

    public function down() {
        Schema::dropIfExists('custom_assets');
    }
};
