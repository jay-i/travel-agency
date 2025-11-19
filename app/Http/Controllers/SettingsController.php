<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
// use App\Models\SocialMedia;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
     public function getSettings()
    {
        $settings = Setting::first();
        // $socialmedias = SocialMedia::get();
        return view('panel.setting.add', compact('settings'));
    }
   

    public function addSettings(Request $request) {
        $request->validate([
            'company_name' => 'required|string',
            'address' => 'required|string',
            'email' => 'required|email',
            'phone_number' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
        ]);
    
        $settings = new Setting;
        $settings->company_name = trim($request->company_name);
        $settings->address = trim($request->address);
        $settings->email = trim($request->email);
        $settings->phone_number = trim($request->phone_number);
        $settings->cac_no = trim($request->cac_no);
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('settings/logos', 'public');
            $settings->logo = $logoPath;
        }
        
        if ($settings->save()) {
            return redirect('panel/setting')->with('success', 'Settings successfully created!');
        }
    
        return redirect('panel/setting')->with('error', 'Oops, something went wrong, try again!');
    }

    public function updateSettings(Request $request, $id) {
        $settings = Setting::findOrFail($id);
        
        $request->validate([
            'company_name' => 'required|string',
            'address' => 'required|string',
            'email' => 'required|email',
            'phone_number' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:1024',
        ]);
    
        $settings->company_name = $request->company_name;
        $settings->address = $request->address;
        $settings->email = $request->email;
        $settings->phone_number = $request->phone_number;
        $settings->cac_no = $request->cac_no;
    
        if ($request->hasFile('logo')) {
            // Delete old logo if exists         

            if ($settings->logo && Storage::disk('public')->exists($settings->logo)) {
                Storage::disk('public')->delete($settings->logo);
            }
            $logoPath = $request->file('logo')->store('settings/logos', 'public');
            $settings->logo = $logoPath;
        }
    
        $settings->save();
    
        return redirect()->route('setting')->with('success', 'Settings updated successfully!');
    }


    // public function getSocialMediaLinks()
    // {
    //     $socialmedias = SocialMedia::get();
    //     return view('panel.socialmedialinks.add', compact( 'socialmedias'));
    // }


    // public function addSocialMedia(Request $request) {
    //     $request->validate([
    //         'link' => 'required|unique:social_media,link',
    //     ], [
    //         'link.unique' => 'This link already exists!',
    //     ]);
    
    //     $socialmedias = new SocialMedia;
    //     $socialmedias->link = trim($request->link);
        
    //     if ($socialmedias->save()) {
    //         return redirect('panel/social')->with('success', 'Social media link successfully created!');
    //     }
    
    //     return redirect('panel/social')->with('error', 'Oops, something went wrong, try again!');
    // }


    // public function editSocialMedia($id)
    // {
    //     $data['getSingle'] = SocialMedia::getSingle($id);
    //     return view('panel.socialmedialinks.edit', $data);
    // }

    // public function updateSocialMedia(Request $request, $id)
    // {
    //     $request->validate([
    //         'link' => 'required|unique:social_media,link,'.$id,
    //     ], [
    //         'link.unique' => 'This link already exists!',
    //     ]);
        
    //     // $social = SocialMedia::getSingle($id);
    //     $social = SocialMedia::findOrFail($id);
    //     $social->link = trim($request->link);
    //     // $social->save();

    //     if ($social->save()) {
    //         return redirect('panel/social')->with('success', 'Social media link successfully updated!');
    //     }

    //     return redirect('panel/social')->with('error', 'Oops, something went wrong, try again!');
    // }

    // public function deleteSocialMedia($id)
    // {
    //     $social = SocialMedia::getSingle($id);
    //     $social->delete();

    //     return redirect('panel/social')->with('success', 'Social media link successfully deleted!');
    // }  
}
