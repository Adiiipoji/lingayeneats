<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Exports\ReservationExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ReservationController extends Controller
{
    public function getNewBookings()
    {
        // Fetch all pending bookings in descending order of creation
        $pendingBookings = Reservation::where('status', 'pending')
                                      ->orderBy('created_at', 'desc')
                                      ->get();

        // Return the result as a JSON response
        return response()->json($pendingBookings);
    }

    public function showUserBookings()
    {
        $userId = auth()->id(); // Get the ID of the authenticated user
        $userbookings = Reservation::where('user_id', $userId)->with('service')->get(); // Fetch bookings for that user

        // Pass the bookings to the view
        return view('home.accepted_bookings', compact('userbookings'));
    }

    public function export()
    {
        return Excel::download(new ReservationExport, 'appointments.xlsx');
    }

    public function showReservations(Request $request)
    {
        $status = $request->input('status');
        $data = $status ? Reservation::with('service')->where('status', $status)->get() : Reservation::with('service')->get();
        return view('admin.show_reservation', compact('data', 'status'));
    }

    public function index()
    {
        $reservations = Reservation::all();
        return response()->json($reservations);
    }

    public function store(Request $request)
    {
        // Validate request data
        $request->validate([
            'Date' => 'required|date',
            'Time' => 'required',
            'service_id' => 'required|exists:services,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'required|string|max:255',
        ]);

        // Use the same casing as in the input names
        $Date = $request->input('Date'); // Change from 'date' to 'Date'
        $Time = $request->input('Time'); // Change from 'time' to 'Time'
        $serviceId = $request->input('service_id');
        $name = $request->input('name');
        $email = $request->input('email');
        $phone = $request->input('phone');
        $userId = auth()->user()->id;

        // Check if the service is already booked at the specified date and time
        $isReservation = Reservation::where('service_id', $serviceId)
            ->where(function ($query) use ($Date, $Time) {
                $query->where('date', $Date)
                      ->where('time', $Time);
            })
            ->exists();

        if ($isReservation) {
            return response()->json(['message' => 'Service already booked. Please try a different date!'], 400);
        }

        // Create new reservation
        $reservation = new Reservation();
        $reservation->service_id = $serviceId;
        $reservation->name = $name;
        $reservation->email = $email;
        $reservation->phone = $phone;
        $reservation->date = $Date; // Ensure this is formatted correctly
        $reservation->time = $Time; // Ensure this is formatted correctly
        $reservation->status = 'Pending';
        $reservation->user_id = $userId; // Set the authenticated user's ID
        $reservation->save();

        return response()->json(['message' => 'Reservation created successfully'], 201);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $reservation->update($request->all());
        return response()->json($reservation, 200);
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();
        return redirect()->route('show_reservations')->with('success', 'Reservation deleted successfully.');
    }

    public function accept($id)
    {
        $reservation = Reservation::find($id);
        if ($reservation) {
            $reservation->status = 'Accepted';
            $reservation->save();
            return redirect()->back()->with('success', 'Reservation accepted successfully!');
        }
        return redirect()->back()->with('error', 'Reservation not found.');
    }

    public function deny($id)
    {
        $reservation = Reservation::find($id);
        if ($reservation) {
            $reservation->status = 'Denied';
            $reservation->save();
            return redirect()->back()->with('success', 'Reservation denied successfully.');
        }
        return redirect()->back()->with('error', 'Reservation not found.');
    }

    public function cancel(Request $request, $id)
    {
        $reservation = Reservation::find($id);
        if ($reservation && $reservation->status === 'Pending') {
            $reservation->status = 'Cancelled';
            $reservation->save();
            return redirect()->back()->with('success', 'Reservation cancelled successfully.');
        }
        return redirect()->back()->with('error', 'Reservation not found or cannot be cancelled.');
    }
}
