<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Reservation; // Assuming Reservation model is for bookings
use Illuminate\Support\Facades\Auth; // For retrieving the authenticated user
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Exports\ServicesExport; // Make sure this is the correct class
use Maatwebsite\Excel\Facades\Excel;

class ServiceController extends Controller
{
    public function export()
    {
        return Excel::download(new ServicesExport, 'services.xlsx'); // Ensure ServicesExport is defined correctly
    }

    public function index()
    {
        $services = Service::all();

        if ($services->isEmpty()) {
            Log::info('No services found.');
        } else {
            Log::info('Services retrieved: ', $services->toArray());
        }

        return view('userblade', compact('services'));
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric',
        'time' => 'nullable|string|max:255',
        'location' => 'nullable|string|max:255',
        'images' => 'required|array|min:1|max:5', // array of files
        'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120' // 5MB each
    ]);

    $service = new Service();
    $service->title = $request->title;
    $service->description = $request->description;
    $service->price = $request->price;
    $service->time = $request->time;
    $service->location = $request->location;

    // Optional lat/lng from client
    if($request->filled('lat')) $service->lat = $request->lat;
    if($request->filled('lng')) $service->lng = $request->lng;

    // Handle multiple images
    $paths = [];
    if($request->hasFile('images')) {
        foreach($request->file('images') as $image) {
            // give unique name
            $filename = Str::random(12) . '_' . time() . '.' . $image->getClientOriginalExtension();
            // store in storage/app/public/service_images
            $stored = $image->storeAs('public/service_images', $filename);
            // store web-accessible path like "service_images/filename.jpg"
            $paths[] = 'service_images/' . $filename;
        }
    }

    $service->images = json_encode($paths);
    $service->save();

    return back()->with('message', 'Service added successfully');
}

    public function show($id)
    {
        $service = Service::findOrFail($id);
        $service->image_url = asset('storage/' . $service->image);

        return response()->json($service);
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }
        $service->delete();
        return response()->json(null, 204);
    }

    // New method for showing history of accepted bookings for the authenticated user
    public function showHistory()
    {
        // Fetch bookings where the user is the owner, and the status is 'Accepted'
        $acceptedBookings = Reservation::where('user_id', Auth::id())
                                        ->where('status', 'Accepted')
                                        ->get();

        // Pass the filtered bookings to the history view
        return view('history', compact('acceptedBookings'));
    }
}
