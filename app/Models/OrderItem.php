<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'ticket_tier_id', 'quantity', 'price'];

    public function order() { return $this->belongsTo(Order::class); }
    public function tier() { return $this->belongsTo(TicketTier::class, 'ticket_tier_id'); }
}
