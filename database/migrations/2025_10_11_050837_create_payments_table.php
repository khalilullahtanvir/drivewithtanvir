<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration
{

   public function up(): void
{
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('enrollment_id');
        $table->decimal('amount', 10, 2);
        $table->string('method')->default('cash'); // cash, bkash, bank ইত্যাদি
        $table->date('payment_date')->nullable();
        $table->string('status')->default('unpaid'); // paid/unpaid
        $table->timestamps();

        $table->foreign('enrollment_id')->references('id')->on('enrollments')->onDelete('cascade');
    });
}

};
