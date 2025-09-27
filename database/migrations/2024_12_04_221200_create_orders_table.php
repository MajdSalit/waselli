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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('diliveryId')->nullable();
            $table->foreign('diliveryId')->references('id')->on('users')->onDelete('cascade'); 
            $table->unsignedBigInteger('userId');
            $table->foreign('userId')->references('id')->on('users')->onDelete('cascade'); 
            $table->unsignedBigInteger('storeId');
            $table->foreign('storeId')->references('id')->on('stores')->onDelete('cascade'); 
            $table->string('order_number'); 
            $table->decimal('total_amount', 8, 2);
            $table->string('location'); 
            $table->text('payment_info'); 
            $table->text('description')->nullable(); 
            $table->string('first_name'); 
            $table->string('last_name'); 
            $table->string('phone_number'); 
            $table->string('order_identifier')->unique();
            $table->enum('order_status', ['pending', 'processing' ,'completed', 'cancelled'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
