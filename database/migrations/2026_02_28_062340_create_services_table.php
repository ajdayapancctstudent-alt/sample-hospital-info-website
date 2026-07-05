<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('icon')->default('stethoscope');
            $table->string('short_desc');
            $table->text('full_desc')->nullable();
            $table->string('photo')->nullable();
            $table->text('additional_photos')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('services'); }
};