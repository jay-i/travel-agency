<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request) 
    {
        // dd(Hash::make(12345678));
        if (!empty(Auth::check()))
        {
            return redirect('panel/dashboard');
        }

        return view("auth.login");
    }

    public function authLogin(Request $request)
    {
        $remember = !empty($request->remember) ? true : false;

        // if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'is_admin' => 1, 'status' => 0, 'is_delete' => 0], $remember))
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember))
        {
            return redirect('panel/dashboard');
        } else {
            return redirect()->back()->with('error', "Incorrect email or password!");
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect(url(''));
    }
}
