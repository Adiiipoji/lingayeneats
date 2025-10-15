<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reservation;
use App\Models\Service;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $userCount = User::count();

        $bookedServicesCount = Reservation::count();

        $upcomingServicesCount = Service::where('service_date', '>', Carbon::now())->count();

        return view('admin2.home', compact('userCount', 'bookedServicesCount', 'upcomingServicesCount'));
    }

    public function home()
{
    $userId = auth()->user()->id;
    $acceptedBookings = Reservation::where('user_id', $userId)
                                    ->where('status', 'Accepted')
                                    ->get();
    return view('home', compact('acceptedBookings'));
}

}

