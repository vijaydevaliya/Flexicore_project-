<?php

namespace App\Http\Controllers\MyAuth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{


    public function showForgotPasswordForm()
    {
        return view('myauth.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'No user found with this email address.');
        }
        $otp = rand(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(10);

        $user->otp = $otp;
        $user->otp_expires_at = $expiresAt;
        $user->save();

        Mail::to($user->email)->send(new \App\Mail\MyAuth\OtpMail($otp));

        // return view('myauth.verify-otp',['email' =>  $user->email]);

        return redirect('/verify-otp')->with('email', $user->email);
    }



    public function showVerifyOtpForm()
    {
        return view('myauth.verify-otp');
    }

    public function resendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['error' => 'No user found with this email address.'], 400);
        }

        $otp = rand(100000, 999999);
        $expiresAt = Carbon::now()->addMinutes(10);

        $user->otp = $otp;
        $user->otp_expires_at = $expiresAt;
        $user->save();

        Mail::to($user->email)->send(new \App\Mail\MyAuth\OtpMail($otp));

        return response()->json(['success' => 'OTP has been sent to your email.']);
    }



    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'User not found with this email.');
        }
        if ($user->otp == $request->otp && Carbon::now()->lt($user->otp_expires_at)) {
            $user->otp_verified_at = Carbon::now();
            $user->save();

            // return view('myauth.reset-password',['email' =>  $user->email]);

            return redirect('/reset-password')->with('email', $user->email);
        } else {
            return back()->with('error', 'Invalid or expired OTP.');
        }

    }

    public function showResetPasswordForm()
    {
        return view('myauth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'User not found.');
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/login')->with('success', 'Password reset successfully. You can now login.');
    }
}
