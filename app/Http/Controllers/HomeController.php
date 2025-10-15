<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\service;
use App\Models\reservation;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{





    public function index(){
        return view('home.userpage');
    }

    public function redirect(){
        $usertype = Auth::user()->usertype;

        if ($usertype == "1") {
            return view('admin2.Home');
        } else {
            return $this->home();
        }
    }

    public function home(){
        $services = Service::all();
        return view('home.userpage', compact('services'));
    }

    public function addReservation(Request $request, $id)
    {
        $Date = $request->input('date');
        $Time = $request->input('time');

        // Check for existing reservation
        $isReservation = Reservation::where('service_id', $id)
            ->where('date', $Date)
            ->where('time', $Time)
            ->exists();

        if ($isReservation) {
            return redirect()->back()->with('message', 'Appointment already booked. Please try a different date!');
        }

        // If no reservation exists, create a new one
        $reservation = new Reservation();
        $reservation->service_id = $id;
        $reservation->name = $request->name;
        $reservation->email = $request->email;
        $reservation->phone = $request->phone;
        $reservation->date = $Date;
        $reservation->time = $Time;

        // Set user_id to the authenticated user's ID
        $reservation->user_id = auth()->user()->id; // Ensure the user is logged in

        $reservation->save();

        return redirect()->back()->with('message', 'Service booked successfully!');
    }





public function service_details($id){
    $service = Service::find($id);
    return view('home.view_reservation', compact('service'));
}

public function checkEmailAvailability(Request $request){
    $email = $request->input('email');

    // Check if the email exists in the database
    $user = User::where('email', $email)->first();

    if ($user) {
        // Email already exists, return error response
        return response()->json(['error' => 'Email already registered'], 400);
    }

    // Email is available, return success response
    return response()->json(['message' => 'Email is available']);
    }

    public function sendPasswordResetLink(Request $request){
    $request->validate(['email' => 'required|email']);

    // Check if the user with the provided email exists
    $user = User::where('email', $request->email)->first();

    if (!$user) {
        return response()->json(['error' => 'User not found'], 404);
    }

    // If the user exists, send the password reset link
    $status = Password::sendResetLink(
        $request->only('email')
    );

    if ($status === Password::RESET_LINK_SENT) {
        return response()->json(['message' => 'Password reset link sent successfully']);
    } else {
        return response()->json(['error' => 'Failed to send password reset link'], 500);
    }
    }

    public function show($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        return response()->json(['user' => $user]);
    }


    public function store(Request $request) {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->password = bcrypt($request->password);

        $user->save();

        return response()->json(['user' => $user]);
    }

}
