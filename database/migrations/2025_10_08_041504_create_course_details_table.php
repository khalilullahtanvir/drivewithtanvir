<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration 
{
 public function up(): void
{
    Schema::create('course_details', function (Blueprint $table) {
        $table->id();
        $table->foreignId('course_id')->constrained('courses')->onDelete('cascade');
        $table->string('duration')->nullable();
        $table->string('instructor_name')->nullable();
        $table->decimal('price', 10, 2)->default(0);
        $table->text('overview')->nullable();
        $table->text('requirements')->nullable();
        $table->boolean('is_featured')->default(false);
        $table->timestamps();
    });
}

};
