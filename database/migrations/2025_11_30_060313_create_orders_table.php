<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Customer name
        $table->string('email'); // Customer email
        $table->decimal('amount', 10, 2); // Payment amount
        $table->string('payment_status')->default('pending'); // pending, success, failed
        $table->string('transaction_id')->nullable(); // Stripe transaction ID
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('orders');
}
};
