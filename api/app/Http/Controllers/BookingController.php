<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use App\Traits\ApiResponse;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    use ApiResponse;

    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['store', 'getAvailableDates', 'getBookingsByDate']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bookings = Booking::all();
        return $this->successResponse(BookingResource::collection($bookings), 'Bookings Found Successfully!', 200);
    }

    public function getAvailableDates()
    {
        $period_days = CarbonPeriod::create(date('Y-m-d', strtotime(now())), date('Y-m-d', strtotime('12/31')));
        $days = [];
        foreach($period_days as $period_day)
        {
            $no_of_people = 0;
            $bookings = Booking::where('booking_date', $period_day->format('Y-m-d'))->get();
            foreach($bookings as $booking)
            {
                $total = $booking->no_of_students + $booking->no_of_teachers;
                $no_of_people += $total;
            }

            if(!$period_day->isSunday() && $no_of_people <= 500)
            {
                array_push($days, $period_day->format('Y-m-d'));
            }
        }

        return $this->successResponse($days, 'Available Dates Found', 200);
    }

    public function getBookingsByDate()
    {
        $bookings = Booking::select(['booking_date', DB::raw('SUM(no_of_teachers + no_of_students) AS no_of_people')])->groupBy('booking_date')->get();
        return $this->successResponse($bookings, 'Bookings By Date Found', 200);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BookingRequest $request)
    {
        $booking = Booking::create($request->all());
        $booking->meals()->attach($request->meals_available);
        return $this->successResponse(new BookingResource($booking), 'Booking Submitted Successfully!', 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function show(Booking $booking)
    {
        return $this->successResponse(new BookingResource($booking), 'Booking Found Successfully!', 200);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Booking $booking)
    {
        $booking->update($request->all());
        return $this->successResponse(new BookingResource($booking), 'Booking Updated Successfully!', 200);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return $this->successResponse(new BookingResource($booking), 'Booking Deleted Successfully!', 200);
    }
}
