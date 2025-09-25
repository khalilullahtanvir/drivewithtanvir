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
        Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->text('description')->nullable();
        $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
        $table->integer('duration_hours')->nullable();
        $table->decimal('price', 10, 2)->nullable();
        $table->enum('level', ['beginner', 'intermediate', 'advanced', 'special'])->default('beginner');
        $table->string('image')->nullable();
        $table->enum('status', ['active', 'inactive'])->default('active');
        $table->rememberToken();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
