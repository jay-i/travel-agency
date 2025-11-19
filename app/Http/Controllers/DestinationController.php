<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    public function getDestinations()
    {
        $data['getDestination'] = Destination::getDestination();
        return view('panel.destinations.list', $data);
    }

    public function addDestination()
    {
        return view('panel.destinations.add');
    }

    public function createDestination(Request $request) {
        $request->validate([
            'name' => 'required|string|unique:destinations,name',
            'description' => 'required|string',
            'status' => 'required|string|in:1,0', 
        ]);
    
        
        $destination = new Destination;
        $destination->name = trim($request->name);

        $slug = Str::slug(
            strtolower(trim($request->name)), 
            '-',                               
            'en'                               
        );
        
        // Handle special characters consistently
        $slug = preg_replace('/[^\w\-]+/', '', $slug); 
        
        // Handle duplicate slugs
        $count = Destination::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug = "{$slug}-" . ($count + 1);
        }

        $destination->slug = $slug;
        $destination->status = trim($request->status);
        $destination->description = trim($request->description);
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('destinations/photo', 'public');
            $destination->photo = $photoPath;
        }
        
        if ($destination->save()) {
            return redirect('panel/destinations')->with('success', 'destination successfully created!');
        }
    
        return redirect('panel/destinations')->with('error', 'Oops, something went wrong, try again!');
    }

    public function editDestination($id)
    {
        $data['getSingle'] = Destination::getSingle($id);
        return view('panel.destinations.edit', $data);
    }

    public function updateDestination(Request $request, $id) {
        $request->validate([
            'name' => 'required|string|unique:destinations,name,'.$id,
            'description' => 'required|string',
            'status' => 'required|string|in:1,0'
        ]);
    
        $destination = Destination::getSingle($id);
        $destination->name = $request->name;
        $destination->status = $request->status;
        $destination->description = $request->description;
    
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
           
            if ($destination->photo && Storage::disk('public')->exists($destination->photo)) {
                Storage::disk('public')->delete($destination->photo);
            }
            $photoPath = $request->file('photo')->store('destinations/photo', 'public');
            $destination->photo = $photoPath;
        }
    
        $destination->save();
    
        return redirect('panel/destinations')->with('success', 'Destination updated successfully!');
    }

    public function deleteDestination($id)
    {
        $destination = Destination::getSingle($id);
        $destination->delete();

        return redirect('panel/destinations')->with('success', 'Destination successfully deleted!');
    }
}
