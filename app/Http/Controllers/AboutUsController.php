<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\AboutUs;
use Illuminate\Support\Facades\Storage;

class AboutUsController extends Controller
{
     public function getAboutUs()
    {
        $abouts = AboutUs::first();
        return view('panel.aboutus.add', compact('abouts'));
    }


    public function addAboutUs(Request $request) {
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'photo' => 'image|mimes:jpeg,png,jpg|max:500',
        ]);
    
        $about = new AboutUs;
        $about->title = trim($request->title);
        $about->description = trim($request->description);
        $about->vision = trim($request->vision);
        $about->mission = trim($request->mission);
        $about->whychooseus = trim($request->whychooseus);
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('aboutus/photo', 'public');
            $about->photo = $photoPath;
        }
        
        if ($about->save()) {
            return redirect('panel/about-us')->with('success', 'About us successfully created!');
        }
    
        return redirect('panel/about-us')->with('error', 'Oops, something went wrong, try again!');
    }

    public function updateAboutUs(Request $request, $id) {
        $about = AboutUs::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'photo' => 'image|mimes:jpeg,png,jpg|max:500',
        ]);
    
        $about->title = $request->title;
        $about->description = $request->description;
        $about->vision = $request->vision;
        $about->mission = $request->mission;
        $about->whychooseus = $request->whychooseus;
    
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
          
            if ($about->photo && Storage::disk('public')->exists($about->photo)) {
                Storage::disk('public')->delete($about->photo);
            }
            $photoPath = $request->file('photo')->store('aboutus/photo', 'public');
            $about->photo = $photoPath;
        }
    
        $about->save();
    
        return redirect()->route('aboutus')->with('success', 'About us updated successfully!');
    }
}
