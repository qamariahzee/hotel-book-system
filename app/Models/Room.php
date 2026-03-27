<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price_per_night',
        'capacity',
        'image',
    ];

    public function bookingDetails()
    {
        return $this->hasMany(BookingDetail::class);
    }
}
