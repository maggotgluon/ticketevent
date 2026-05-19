<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_tiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., VIP, Early Bird, Regular
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('total_quantity');
            $table->integer('available_quantity');
            $table->string('image_path')->nullable();
            $table->timestamps();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->enum('type', ['percentage', 'fixed']);
            $table->decimal('value', 10, 2);
            $table->integer('limit')->nullable();
            $table->integer('used')->default(0);
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('event_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('path');
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->string('location_name')->nullable();
            $table->string('google_maps_url')->nullable();
            $table->dateTime('event_date')->nullable();
            $table->string('slug')->unique()->nullable();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('ticket_tier_id')->nullable()->constrained();
            $table->foreignId('coupon_id')->nullable()->constrained();
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->foreignId('user_id')->nullable()->constrained(); // For client login
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_images');
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('ticket_tiers');
        
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['location_name', 'google_maps_url', 'event_date', 'slug']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['ticket_tier_id']);
            $table->dropForeign(['coupon_id']);
            $table->dropForeign(['user_id']);
            $table->dropColumn(['ticket_tier_id', 'coupon_id', 'discount_amount', 'total_amount', 'user_id']);
        });
    }
};
