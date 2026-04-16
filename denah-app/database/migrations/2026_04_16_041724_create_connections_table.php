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
    Schema::create('connections', function (Blueprint $table) {
        $table->id();
        $table->foreignId('floor_id')->constrained()->onDelete('cascade');
        $table->unsignedBigInteger('from_id'); // ID Objek Awal
        $table->unsignedBigInteger('to_id');   // ID Objek Tujuan
        $table->timestamps();

        // Relasi ke tabel map_objects
        $table->foreign('from_id')->references('id')->on('map_objects')->onDelete('cascade');
        $table->foreign('to_id')->references('id')->on('map_objects')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('connections');
    }
};
