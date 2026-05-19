<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TicketTier extends Model
{
    protected $fillable = ['event_id', 'name', 'description', 'price', 'total_quantity', 'available_quantity', 'image_path'];

    public function event() { return $this->belongsTo(Event::class); }
}
