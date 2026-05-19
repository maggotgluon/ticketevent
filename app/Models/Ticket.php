<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = ['order_id', 'ticket_tier_id', 'unique_token', 'is_checked_in', 'checked_in_at', 'checked_in_by'];

    protected $casts = [
        'is_checked_in' => 'boolean',
        'checked_in_at' => 'datetime',
    ];

    public function order() { return $this->belongsTo(Order::class); }
    public function tier() { return $this->belongsTo(TicketTier::class, 'ticket_tier_id'); }
    public function scanner() { return $this->belongsTo(User::class, 'checked_in_by'); }
}
