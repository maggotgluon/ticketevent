<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = ['code', 'type', 'value', 'limit', 'used', 'expires_at'];

    protected $casts = ['expires_at' => 'datetime'];

    public function isValid()
    {
        if ($this->expires_at && $this->expires_at->isPast()) return false;
        if ($this->limit && $this->used >= $this->limit) return false;
        return true;
    }
}
