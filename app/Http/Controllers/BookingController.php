<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use App\Models\Staff;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{

    public function services()
    {
        $categories = Category::with('services')->get();
        return view('booking.services', compact('categories'));
    }


    public function staff($serviceId)
{
    $service = Service::findOrFail($serviceId);
    $staff = Staff::all();

    return view('booking.staff', compact('staff', 'service'));
}


    public function time($serviceId, $staffId)
    {
        $service = Service::findOrFail($serviceId);
        $staff = Staff::findOrFail($staffId);

        return view('booking.time', compact('service','staff'));
    }

    public function payment(Request $request, $serviceId, $staffId)
    {
        $service = Service::findOrFail($serviceId);
        $staff = Staff::findOrFail($staffId);

        $date = $request->date;
        $time = $request->time;

        return view('booking.payment', compact('service','staff','date','time'));
    }


    public function store(Request $request)
    {
        Booking::create([
            'user_id'=>Auth::id(),
            'service_id'=>$request->service_id,
            'staff_id'=>$request->staff_id,
            'booking_date'=>$request->date,
            'booking_time'=>$request->time,
            'status'=>'Pending'
        ]);

        return redirect()->route('booking.success');
    }


    public function success()
    {
        $booking = Booking::latest()->where('user_id', auth()->id())->first();

        return view('booking.success', compact('booking'));
    }
}
