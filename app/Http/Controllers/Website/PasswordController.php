<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\ResetPasswordMail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Log;

class PasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Please enter your email address.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Email does not exist.');
        }

        try {
            // Generate secure random token
            $token = Str::random(64);

            // Save token to password_resets table
            DB::table('password_resets')->updateOrInsert(
                ['email' => $user->email],
                ['token' => $token, 'created_at' => Carbon::now()]
            );

            // Reset link
            $resetUrl = url('/reset-password/' . $token);

            // Send mail using Blade view (no Mailable)
            Mail::send('emails.reset-password', ['resetUrl' => $resetUrl, 'user' => $user], function ($message) use ($user) {
                $message->to($user->email);
                $message->subject('Reset Your Password');
                $message->from('rkdeveloper011@gmail.com', 'WealthBuilder');
            });

            return redirect()->back()->with('message', 'Reset link sent successfully to your email.');
        } catch (Exception $e) {
            // Log error for debugging
            Log::error('Password reset mail failed: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Something went wrong while sending the email. Please try again later.');
        }
    }

    // Show reset password form
    public function showResetForm($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    // Handle reset password submission
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);

        $reset = DB::table('password_resets')->where('token', $request->token)->first();

        if (!$reset) {
            return redirect()->route('forgot.password')->with('error', 'Invalid or expired token.');
        }

        $user = User::where('email', $reset->email)->first();

        $user->password = bcrypt($request->password);
        $user->save();

        // Delete token after reset
        DB::table('password_resets')->where('email', $user->email)->delete();

        return redirect()->route('login')->with('message', 'Password reset successfully. You can now login.');
    }
}
