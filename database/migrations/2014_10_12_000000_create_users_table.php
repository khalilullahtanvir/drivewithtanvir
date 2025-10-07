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
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');
        $table->string('phone')->nullable();     // নতুন ফিল্ড
        $table->string('address')->nullable();   // নতুন ফিল্ড
        $table->string('user_type')->default('student'); // নতুন ফিল্ড
        $table->rememberToken();
        $table->timestamps();
    });
}
};