<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::create('map_objects', function (Blueprint $table) {
        $table->id();
        $table->foreignId('floor_id')->constrained()->onDelete('cascade');
        $table->string('name');
        $table->string('type'); // 'pc', 'printer', 'table', dll
        $table->text('description')->nullable(); // UNTUK DETAIL PC/PRINTER
        $table->float('x')->default(100);
        $table->float('y')->default(100);
        $table->float('width')->default(80);
        $table->float('height')->default(80);
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('map_objects');
    }
    
};
