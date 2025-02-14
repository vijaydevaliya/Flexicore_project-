<?php

namespace App\Http\Controllers\MyAuth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Mail\MyAuth\EmailVerification;
use Illuminate\Support\Facades\Mail;


class VerificationController extends Controller
{
    public function verifyEmail($id, $token)
    {
        $user = User::find($id);

        if (!$user || $user->verification_token !== $token) {
            return redirect('/login')->with('error', 'Invalid or expired verification link.');
        }

        $user->email_verified_at = now();
        $user->verification_token = null;
        $user->save();

        return redirect('/login')->with('success', 'Email verified successfully. You can now log in.');
    }

    public function resendVerificationEmail(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return redirect()->back()->with('error', 'User not found with this email.');
        }
        if ($user->hasVerifiedEmail()) {
            return redirect()->back()->with('success', 'Your email is already verified.');
        }

        $token = $user->generateVerificationToken();
        Mail::to($user->email)->send(new EmailVerification($user, $token));

        return redirect()->back()->with('success', 'A new verification link has been sent to your email address.');
    }
}
