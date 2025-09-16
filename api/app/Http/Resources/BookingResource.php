<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            "id" => $this->id,
            "customer_name" => $this->customer_name,
            "customer_email" => $this->customer_email,
            "school_name" => $this->school_name,
            "no_of_students" => $this->no_of_students,
            "grade" => $this->grade,
            "no_of_teachers" => $this->no_of_teachers,
            "confirmed" => $this->confirmed,
            "meals" => $this->meals,
            "meals_available" => $this->meals_available->pluck('meal_id'),
            "unit_cost" => $this->unit_cost,
            "computers_required" => $this->computers_required,
            "booking_date" => $this->booking_date,
            "package" => $this->package,
            "status" => $this->status
        ];
    }
}
