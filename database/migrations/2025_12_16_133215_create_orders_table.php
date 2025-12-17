<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Customer details (snapshot at order time)
            $table->string('name', 150);
            $table->string('email', 150);
            $table->string('phone', 20);

            // Address
            $table->text('address');
            $table->string('city', 100);
            $table->string('state', 100);
            $table->string('pincode', 10);

            // Payment
            $table->enum('payment_method', ['cod', 'online']);

            // Amounts
            $table->decimal('subtotal', 10, 2);
            $table->decimal('shipping', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('cod_fee', 10, 2)->default(0);
            $table->decimal('online_discount', 10, 2)->default(0);
            $table->decimal('final_total', 10, 2);

            // Coupon & status
            $table->string('coupon_code', 50)->nullable();
            $table->enum('status', ['pending', 'shipped', 'delivered', 'cancelled'])
                  ->default('pending');

            // Payment status & timestamps
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])
                  ->default('pending');
            $table->timestamp('placed_at')->nullable();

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
