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
        Schema::create('tracks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('artist')->nullable();
            $table->string('lyrics_path')->nullable();
            $table->string('checksum', 64)->nullable()->unique(); // бывш. unique
            $table->unsignedBigInteger('duration_ms')->nullable();
            $table->string('source')->nullable();
            $table->string('file');
            $table->string('cover')->nullable();
            $table->string('video')->nullable();
            // timestamps НЕ добавляем — в модели public $timestamps = false
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tracks');
    }
};
