<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function registercreate()
    {

        return view('register');
    }

    public function registerstore(Request $request)
    {

        $request->validate([
            //uname name=uname
            'uname' => 'required',
            'email' => 'required',
            'psw' => 'required',
        ]);

        $rty = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->number,
            'username' => $request->uname,
            'password' => $request->psw,
        ]);
        

        return redirect()->route('login')->with('success', 'Registration successful. Please login.');
    }

    public function showLoginForm()
    {
        return view('login');
    }
    

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirect based on role
           
                return view('layouts.new');
           
                
            }
        }

        // return back()->withErrors([
        //     'email' => 'Invalid credentials.',
        // ]);
    
    

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
