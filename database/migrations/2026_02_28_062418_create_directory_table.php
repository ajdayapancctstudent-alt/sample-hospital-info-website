<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('directory', function (Blueprint $table) {
            $table->id();
            $table->string('department');
            $table->string('building')->nullable();
            $table->string('floor')->nullable();
            $table->string('room_number')->nullable();
            $table->string('nurse_station')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('directory'); }
};