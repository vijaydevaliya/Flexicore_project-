<?php

namespace App\Http\Controllers\MyAuth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash; // Import the Hash facade
use App\Models\User; // Import the User model

class LoginController extends Controller
{
    public function index()
    {
        return view('myauth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]{8,}$/',
            ]
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {

            if (!$user->email_verified_at) {
                return redirect()->back()->with('error', 'Please verify your email before logging in.');
            }

            Auth::login($user);

            if ($user->role_as == 1) {
                return redirect('admin/dashboard');
            }

            return redirect()->intended('/');
        }

        return redirect()->back()->with('error', 'Invalid credentials');
    }

    public function logout()
    {
        Auth::logout();
        Session::flush();

        return redirect('/login');
    }
}
