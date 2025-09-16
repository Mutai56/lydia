<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'bookings';

    protected $fillable = [
        'customer_name',
        'customer_email',
        'school_name',
        'no_of_students',
        'grade',
        'no_of_teachers',
        'confirmed',
        'meals',
        'unit_cost',
        'computers_required',
        'booking_date',
        'package',
        'status'
    ];

    public function meals()
	{
		return $this->belongsToMany(BookingMeal::class, 'booking_meals', 'booking_id', 'meal_id');
	}

    public function meals_available()
	{
		return $this->hasMany(BookingMeal::class, 'booking_id', 'id');
	}
}
