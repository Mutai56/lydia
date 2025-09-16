<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingMeal extends Model
{
    use HasFactory;

    protected $table = 'booking_meals';

    protected $fillable = [
        'booking_id',
        'meal_id'
    ];
    
    public function booking()
    {
        return $this->hasOne(Booking::class, 'id', 'booking_id');
    }
}