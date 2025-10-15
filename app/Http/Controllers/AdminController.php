<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\reservation;

use App\Models\Service;

class AdminController extends Controller
{
   public function add_service(Request $request)
{
    $service = new Service;

    $service->service_title = $request->title;
    $service->description = $request->description;
    $service->price = $request->price;
    $service->time = $request->time;
    $service->location = $request->location;

    // Handle multiple images
    if ($request->hasFile('images')) {
        $imagePaths = [];
        foreach ($request->file('images') as $image) {
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('service_img'), $imageName);
            $imagePaths[] = 'service_img/' . $imageName;
        }
        $service->images = json_encode($imagePaths);
    }

    $service->save();

    return redirect()->back()->with('message', 'Service Added Successfully');
}


    public function create_service()  {
        return view('admin.service');
    }

    public function show_service(){
        $service = service::all();
        return view('admin.show_service', compact('service'));
    }

    public function delete_service($id){
        $service=service::find($id);
        $service->delete();
        return redirect()->back()->with('message','Service Deleted Successfully');
    }

        public function show_reservation(){
            $data = Reservation::with('service')->get();
            return view('admin.show_reservation', compact('data'));
        }

        public function edit($id)
    {
        $service = Service::find($id);
        return view('admin.update_service', compact('service'));
    }

    // Handle the update
    public function update(Request $request, $id)
    {
        $service = Service::find($id);
        $service->service_title = $request->service_title;
        $service->description = $request->description;
        $service->price = $request->price;

        // Check if a new image is uploaded
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $request->file('image')->move('service_img', $imageName);
            $service->image = $imageName;
        }

        $service->save();

        return redirect()->back()->with('message', 'Service updated successfully!');
    }

    public function updatestatus(Request $request,$id){
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $service = Service::findOrFail($id);
        $service->status = $request->input('status');
        $service->save();

        return redirect()->back()->with('success', 'Service status updated successfully.');
    }

}
