<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\Student;

class StudentController extends Controller
{
    //

    function protal(){
        return view('user-portal.user-portal');
    }

    public function add_user(Request $request)
    {
       
     if($request->password == $request->password_confirmation){

          // Insert into DB
        $user = new Student();
        $user->uname = $request->uname;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status = 'panding'; // default value
        $user->key = $request->key;
        $user->password = Hash::make($request->password);
        $user->save();

         session(['user' => $user]);

        return redirect('user-portal')->with('success', 'User registered successfully!');

     }else{
        return redirect()->back()->with('error', 'Passwords do not match Confirm Password!');

     }
 }

        function login(Request $request){

        // Find user by email
        $user = Student::where('email', $request->email)->first();

        
        if ($user && Hash::check($request->password, $user->password)) {
            // store in session
            session(['user' => $user]);

            return redirect('user-portal')->with('success', 'Login successful!');
        } else {
            return redirect()->back()->with('error', 'Invalid email or password!');
        }
    }

  public function forget(Request $request)
{
    // Check if password & confirm password match
    if ($request->password !== $request->confirm_password) {
        return redirect()->back()->with('error', 'Passwords do not match!');
    }

    // Find user by email
    $user = Student::where('email', $request->email)->first();

    if ($user) {
        // Check key
        if ($request->key === $user->key) {
            // Update password
            $user->password = Hash::make($request->password);
            $user->save();

            // store in session
            session(['user' => $user]);

            return redirect('user-portal')->with('success', 'Login successful!');
            
        } else {
            return redirect()->back()->with('error', 'Invalid key provided!');
        }
    } else {
        return redirect()->back()->with('error', 'No user found with this email!');
    }
}


    public function logout(){
    // Remove user from session
      session()->pull('user');
    return redirect()->back()->with('success', 'You have been logged out successfully!');
}




}
