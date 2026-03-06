<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Booking;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
{
    $now = Carbon::now();

    $upcomingBooking = Booking::where('user_id', auth()->id())
        ->whereDate('booking_date', $now->toDateString())
        ->whereTime('booking_time', '>=', $now->format('H:i:s'))
        ->first();

    $notify = false;

    if ($upcomingBooking) {
        $bookingDateTime = Carbon::parse(
            $upcomingBooking->booking_date . ' ' . $upcomingBooking->booking_time
        );

        if ($bookingDateTime->diffInMinutes($now) <= 30) {
            $notify = true;
        }
    }

    return view('home', compact('notify'));
}
    
}
