<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testimony;
use Illuminate\Support\Facades\Storage;

class TestimonyController extends Controller
{
    public function getTestimonies()
    {
        $data['getTestimony'] = Testimony::getTestimony();
        return view('panel.testimonies.list', $data);
    }

    public function addTestimony()
    {
        return view('panel.testimonies.add');
    }

    public function createTestimony(Request $request) {
        $request->validate([
            'name' => 'required|string',
            'review' => 'required|string',
            'status' => 'required|string|in:1,0', 
        ]);
    
        $testimony = new Testimony;
        $testimony->name = trim($request->name);
        $testimony->country = trim($request->country);
        $testimony->review = trim($request->review);
        $testimony->status = trim($request->status);
        
        
        if ($testimony->save()) {
            return redirect('panel/testimonies')->with('success', 'Testimony successfully created!');
        }
    
        return redirect('panel/testimonies')->with('error', 'Oops, something went wrong, try again!');
    }

    public function editTestimony($id)
    {
        $data['getSingle'] = Testimony::getSingle($id);
        return view('panel.testimonies.edit', $data);
    }

    public function updateTestimony(Request $request, $id) {
        $request->validate([
            'name' => 'required|string',
            'review' => 'required|string',
            'status' => 'required|string|in:1,0'
        ]);
    
        $testimony = Testimony::getSingle($id);
        $testimony->name = $request->name;
        $testimony->country = $request->country;
        $testimony->review = $request->review;
        $testimony->status = $request->status;
        $testimony->save();
    
        return redirect('panel/testimonies')->with('success', 'Testimony updated successfully!');
    }

    public function deleteTestimony($id)
    {
        $testimony = Testimony::getSingle($id);
        $testimony->delete();

        return redirect('panel/testimonies')->with('success', 'Testimony successfully deleted!');
    }
}
