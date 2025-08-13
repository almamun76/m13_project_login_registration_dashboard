<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        // retrieve the value of the cookie named 'auth_user' from the request and use it to find the logged-in user in the database.
        // pass that user’s info to the dashboard view
        $user = User::find(request()->cookie('auth_user'));
        return view('dashboard', compact('user'));
    }
}
