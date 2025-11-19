<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function dashboard()
    {
        try {
            // Get counts with more efficient queries
            $counts = [
                'users' => User::count(),
                'roles' => Role::count(),
                'contacts' => Contact::count(),
            ];

            // You could add additional metrics here
            $additionalMetrics = [
                // 'active_users' => User::where('active', true)->count(),
                // 'today_contacts' => Contact::whereDate('created_at', today())->count(),
            ];

            return view('panel.dashboard', array_merge($counts, $additionalMetrics));

        } catch (\Exception $e) {
            // Log the error
            \Log::error('Dashboard Error: ' . $e->getMessage());
            
            // Return with default values if there's an error
            return view('panel.dashboard', [
                'users' => 0,
                'roles' => 0,
                'contacts' => 0
            ]);
        }
    }

    public function getContacts()
    {
        $data['getContact'] = Contact::getContact();
        return view('panel.contact.list', $data);
    }

    public function singleContact($id)
    {
        $data['getSingle'] = Contact::getSingle($id);
        return view('panel.contact.single', $data);
    }

    public function deleteContact($id)
    {
        $contact = Contact::getSingle($id);
        $contact->delete();

        return redirect()->back()->with('success', 'Contact successfully deleted!');
    }
}
