<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormNotification;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class ContactController extends Controller
{
    public function contact()
    {
        return view('contact');
    }

    public function createContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
            'phone' => 'nullable|string|max:11',
            'g-recaptcha-response' => function ($attribute, $value, $fail) {
                $secretKey = config('services.recaptcha.secret');
                $response = $value;
                $userIP = $_SERVER['REMOTE_ADDR'];
                $url = "https://www.google.com/recaptcha/api/siteverify?secret=$secretKey&response=$response&remoteip=$userIP";
                $response = file_get_contents($url);
                $response = json_decode($response);
                // dd($response);
                if (!$response->success) {
                    Session::flash('g-recaptcha-response', 'Please check reCaptcha');
                    Session::flash('alert-class', 'alert-danger');
                    $fail($attribute. 'Please check reCaptcha');
                }
            },
        ]);

        $contact = new Contact;
        $contact->name = trim($request->name);
        $contact->email = trim($request->email);
        $contact->subject = trim($request->subject);
        $contact->phone = trim($request->phone) ?? null;
        $contact->message = trim($request->message);

        try {
            if ($contact->save()) {
                $recipients = [
                    'info@eketomglobal.com',
                    // optional: config('mail.from.address') // Your default from address
                ];

                try {
                    Mail::to($recipients)
                        ->send(new ContactFormNotification($contact));
                    
                    Log::info('Email sent to: '.implode(', ', $recipients));
                    return back()->with('success', 'Your message has been sent successfully. We will get back to you soon!');
                    
                } catch (\Exception $e) {
                    Log::error('Email failed: '.$e->getMessage());
                    return back()->with('success', 'Message received! (Email notification failed)');
                }
            }
        } catch (\Exception $e) {
            Log::error('Contact save failed: '.$e->getMessage());
            return back()->withInput()->with('error', 'Error submitting form');
        }
    }
}
