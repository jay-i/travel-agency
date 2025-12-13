<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AboutUs;
use App\Models\Destination;
use App\Models\Testimony;

class IndexController extends Controller
{
    public function index()
    {
        $about = AboutUs::first();
        $destinations = Destination::where('status', '=', 1)->get();
        $testimonies = Testimony::where('status', '=', 1)->take(3)->get();
       
        return view("index", compact('about', 'destinations', 'testimonies'));
    }

    public function about()
    {
        return view("about");
    }
    public function ourDestinations()
    {
        return view("destination");
    }
    public function visas()
    {
        return view("visa");
    }
    public function contactUs()
    {
        return view("contact");
    }

     public function Destinations()
    {
        $destinations = Destination::where('status', '=', 1)->get();
    }

    public function singleDestination($slug)
    {
        $destination = Destination::where('slug', $slug)->firstOrFail();
        $destinations = Destination::where('status', '=', 1)->get();
        return view('singledestination', compact('destination', 'destinations'));
    }
}
