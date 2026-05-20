<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{

    public function login(Request $req)
    {
        // 1. Validate the incoming input
        $credentials = $req->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // 2. Attempt to log the user in
        // Auth::attempt automatically checks the credentials against the DB
        if (Auth::attempt($credentials)) {

            // 3. Regenerate the session to prevent session fixation attacks
            $req->session()->regenerate();

            // 4. Redirect to the home page
            return redirect()->intended('home');
        }
    }


    public function logout(Request $request)
    {
        Auth::logout();

        // 2. Invalidate the user's session data to clear out stored information
        $request->session()->invalidate();

        // 3. Regenerate the CSRF token to prevent session hijacking
        $request->session()->regenerateToken();

        // 4. Action complete! Redirect them back to the login page
        return redirect('/login');
    }
}
