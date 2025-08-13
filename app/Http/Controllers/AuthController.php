<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    // This showRegister() method  controls access to the registration page based on whether the user is already logged in
    public function showRegister()
    {
        // if the incoming HTTP request contains a cookie named 'auth_user', the user is considered logged in. Then instead of showing the registration page, the user is redirected to the route named 'dashboard'.
        if (request()->cookie('auth_user')) {
            return redirect()->route('dashboard');
        }
        // If the cookie does not exist or user is not logged in, register.blade.php view is returned to show the registration form.
        return view('register');
    }

    public function register(Request $request)
    {
        // validating requested data
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // store requested data
       $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        // redirect the user to the route named 'login' with attaching a success flash message
        return redirect()->route('login')->with('success', 'Registration successful. Please login.');
    }

    public function showLogin()
    {
        // if the incoming HTTP request contains a cookie named 'auth_user', the user is considered logged in. Then instead of showing the registration page, the user is redirected to the route named 'dashboard'.
        if (request()->cookie('auth_user')) {
            return redirect()->route('dashboard');
        }
        // If the cookie does not exist or user is not logged in, login.blade.php view is returned to show the login form.
        return view('login');
    }

    // this method is expecting a Request object containing form data from the login page (email & password)
    public function login(Request $request)
    {
        $request->validate([
            // checking email field exists and is in a valid email format.
            'email'    => 'required|email',
            // checking password field exists
            'password' => 'required',
        ]);

        // looks for the first user record with the email entered by the user and assign into $user variable
        // If no match is found, $user will be null
        $user = User::where('email', $request->email)->first();

        // if ($user not exist) or (the entered password does not matches the stored hashed password)
        if (!$user || !Hash::check($request->password, $user->password)) {
            // Sends the user back to the previous page (i.e login form) with a flash message
            return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
        }

        // if $user exist and the entered password matches the stored hashed password
        // user redirected to the route named 'dashboard'
        // create a cookie 'auth_user' and sets $user->id as it's value
        // the cookie will expire in 60 minutes
        return redirect()->route('dashboard')
            ->withCookie(cookie('auth_user', $user->id, 60)); // 60 minutes
    }

    // log out and remove cookie from the browser named 'auth_user'
    public function logout()
    {
        $cookie = Cookie::forget('auth_user');
        return redirect()->route('login')->cookie($cookie);
    }
}

