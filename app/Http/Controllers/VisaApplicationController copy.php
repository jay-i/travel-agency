<?php

namespace App\Http\Controllers;

use App\Models\VisaApplication;
use App\Http\Requests\VisaApplicationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VisaApplicationController extends Controller
{
    public function create()
    {
        $countries = [
            'usa' => 'United States',
            'uk' => 'United Kingdom',
            'canada' => 'Canada',
            'australia' => 'Australia',
            'germany' => 'Germany',
            'france' => 'France',
            'italy' => 'Italy',
            'spain' => 'Spain',
            'china' => 'China',
            'japan' => 'Japan',
        ];

        $passportCountries = [
            'nigeria' => 'Nigeria',
            'ghana' => 'Ghana',
            'south-africa' => 'South Africa',
            'kenya' => 'Kenya',
            'egypt' => 'Egypt',
        ];

        return view('visa.application', compact('countries', 'passportCountries'));
    }

    public function store(VisaApplicationRequest $request)
    {
        try {
            // Handle file upload
            if ($request->hasFile('passport_upload')) {
                $file = $request->file('passport_upload');
                $fileName = 'passport_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('passports', $fileName, 'public');
            }

            // Create visa application
            $visaApplication = VisaApplication::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'departure_date' => $request->departure_date,
                'return_date' => $request->return_date,
                'destination_country' => $request->destination_country,
                'passport_country' => $request->passport_country,
                'passport_number' => $request->passport_number,
                'passport_file_path' => $filePath ?? null,
                'message' => $request->message,
                'terms_accepted' => true,
                'status' => 'pending',
            ]);

            // Send email notification (you can implement this later)
            // Mail::to($request->email)->send(new VisaApplicationSubmitted($visaApplication));

            return redirect()->route('visa.success', $visaApplication->application_number)
                ->with('success', 'Your visa application has been submitted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'There was an error submitting your application. Please try again.')
                ->withInput();
        }
    }

    public function success($applicationNumber)
    {
        $application = VisaApplication::where('application_number', $applicationNumber)->firstOrFail();
        
        return view('visa.success', compact('application'));
    }

    public function show($id)
    {
        $application = VisaApplication::findOrFail($id);
        return view('visa.show', compact('application'));
    }

    public function index()
    {
        $applications = VisaApplication::latest()->paginate(10);
        return view('visa.index', compact('applications'));
    }
}