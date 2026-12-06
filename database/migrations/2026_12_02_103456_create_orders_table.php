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
        // Stores placed customer orders and tracks order, delivery and payment progress
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Links each order to the customer who placed it, removes orders if the user account is deleted
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Combined total cost of all items in the order
            $table->decimal('total_price', 10, 2);

            // Order lifecycle, shipping/delivery, and payment tracking statuses
            $table->string('status')->default('pending');
            $table->string('delivery_status')->default('pending');
            $table->string('payment_status')->default('unpaid');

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
