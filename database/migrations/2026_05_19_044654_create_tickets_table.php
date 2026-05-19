<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('ticket_tier_id')->constrained();
            $table->string('unique_token')->unique();
            $table->boolean('is_checked_in')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
        });

        if (Schema::hasColumn('orders', 'ticket_token') && config('database.default') !== 'sqlite') {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('ticket_token');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
        Schema::table('orders', function (Blueprint $table) {
            $table->string('ticket_token')->nullable()->unique();
        });
    }
};
