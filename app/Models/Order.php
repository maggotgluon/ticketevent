<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'customer_name',
        'customer_email',
        'quantity',
        'ticket_token',
        'line_user_id',
        'status',
        'payment_method',
        'payment_proof_path',
        'is_checked_in',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
