<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'customer_name' => 'required|string',
            'customer_email' => 'required|string',
            'school_name' => 'required|string',
            'no_of_students' => 'required|integer',
            'grade' => 'required|integer',
            'no_of_teachers' => 'required|integer',
            'confirmed' => 'required|integer',
            'meals' => 'required|integer',
            'unit_cost' => 'required|integer'
        ];
    }
}
