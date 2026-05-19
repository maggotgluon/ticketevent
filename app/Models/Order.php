<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'event_id', 'customer_name', 'customer_email', 'line_user_id', 
        'status', 'payment_method', 'payment_proof_path', 'is_checked_in',
        'coupon_id', 'discount_amount', 'total_amount', 'user_id', 'token'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->token = \Illuminate\Support\Str::random(32);
        });
    }

    public function event() { return $this->belongsTo(Event::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function tickets() { return $this->hasMany(Ticket::class); }
    public function coupon() { return $this->belongsTo(Coupon::class); }
    public function user() { return $this->belongsTo(User::class); }
}
