<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    protected $fillable = [
        'title', 'description', 'price', 'total_tickets', 
        'location_name', 'google_maps_url', 'event_date', 'slug', 'primary_color'
    ];

    protected $casts = [
        'event_date' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($event) {
            $event->slug = Str::slug($event->title);
        });
    }

    public function tiers() { return $this->hasMany(TicketTier::class); }
    public function images() { return $this->hasMany(EventImage::class); }
    public function primaryImage() { return $this->hasOne(EventImage::class)->where('is_primary', true); }
    public function orders() { return $this->hasMany(Order::class); }
}
