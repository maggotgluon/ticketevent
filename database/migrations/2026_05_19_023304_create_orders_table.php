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
        Schema::create('orders', function (Blueprint $blueprint) {
            $blueprint->id();
            $blueprint->foreignId('event_id')->constrained('events')->onDelete('cascade');
            $blueprint->string('customer_name');
            $blueprint->string('customer_email')->nullable();
            $blueprint->integer('quantity');
            $blueprint->string('ticket_token')->unique()->nullable();
            $blueprint->string('line_user_id')->nullable();
            $blueprint->string('status')->default('pending');
            $blueprint->string('payment_method')->nullable();
            $blueprint->string('payment_proof_path')->nullable();
            $blueprint->boolean('is_checked_in')->default(false);
            $blueprint->timestamps();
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
