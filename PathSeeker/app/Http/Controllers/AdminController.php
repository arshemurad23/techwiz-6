<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminController extends Controller
{

     function count(){
         return view('admin-dashboard.dashboard');
    }


    public function login(Request $request)
    {
       
        // find admin
        $admin = Admin::where('email', $request->email)->first();

        if ($admin) {
            // check password
            if (Hash::check($request->password, $admin->password)) {
                // store admin id in session
                session(['admin' => $admin]);

                return redirect('admin-dashboard')->with('success', 'Login successful!');

            } else {
                return redirect()->back()->with('password', 'Invalid Password!');
            }
        } else {
            return redirect()->back()->with('email', 'Invalid Email!');
        }
    }

   


public function forget_password(Request $request)
{
    // Step 1: Check if passwords match
    if ($request->password === $request->confirm_password) {

        // Step 2: Find admin by username
        $admin = Admin::where('name', $request->uname)->first();

        if ($admin) {
            // Step 3: Check security key
            if ($admin->key == $request->key) {

                // Step 4: Update password (hashed)
                $admin->password = Hash::make($request->password);
                $admin->save();
                session(['admin' => $admin]);
                return redirect('admin-dashboard');
            } else {
                return redirect()->back()->with('error', 'Key is wrong!');
            }
        } else {
            return redirect()->back()->with('error', 'User not found!');
        }
    } else {
        return redirect()->back()->with('error', 'Passwords do not match Confirm Password!');
    }
}


}
