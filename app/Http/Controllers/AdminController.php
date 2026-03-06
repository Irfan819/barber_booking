<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\Service;
use App\Models\Staff;
use Carbon\Carbon;

class AdminController extends Controller
{

    private function checkAdmin()
    {
        if(!auth()->check() || auth()->user()->role !== 'admin'){
            abort(403);
        }
    }


    public function dashboard()
    {
        $this->checkAdmin();

        $totalBookings = Booking::count();

        $todayBookings = Booking::whereDate(
            'booking_date',
            Carbon::today()
        )->count();

        $totalUsers = User::count();

        $totalServices = Service::count();

        $totalStaff = Staff::count();

        return view('admin.dashboard', compact(
            'totalBookings',
            'todayBookings',
            'totalUsers',
            'totalServices',
            'totalStaff'
        ));
    }


    public function bookings()
    {
        $this->checkAdmin();

        $bookings = Booking::with([
            'user',
            'service',
            'staff'
        ])->latest()->get();

        return view('admin.bookings', compact('bookings'));
    }


    public function updateBookingStatus(Booking $booking)
    {
        $this->checkAdmin();

        $booking->status = request('status');
        $booking->save();

        return back();
    }

}