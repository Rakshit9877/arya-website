<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    // Show login page
    public function login()
    {
        return view('signin.login');
    }

    // Handle AJAX login (returns JSON)
    // public function authenticate(Request $request)
    // {
    //     // Validate inputs
    //     $validator = Validator::make($request->all(), [
    //         'email'    => 'required|email',
    //         'password' => 'required|string|min:6',
    //         'remember' => 'nullable|boolean',
    //     ]);

    //     if ($validator->fails()) {
    //         // Return validation errors as JSON (422)
    //         return response()->json([
    //             'status' => 'error',
    //             'errors' => $validator->errors()
    //         ], 422);
    //     }

    //     $credentials = $request->only('email', 'password');
    //     $remember = $request->filled('remember') && $request->remember == '1';

    //     if (Auth::attempt($credentials, $remember)) {
    //         // Regenerate session to prevent fixation
    //         $request->session()->regenerate();

    //         // Return success + redirect URL (AJAX will redirect)
    //         return response()->json([
    //             'status'   => 'success',
    //             'message'  => 'Logged in successfully.',
    //             'redirect' => route('index') // or change to your dashboard route
    //         ], 200);
    //     }

    //     // Invalid credentials — return as validation-like error (422) so JS displays nicely
    //     return response()->json([
    //         'status' => 'error',
    //         'errors' => ['Invalid credentials. Please check your email and password.']
    //     ], 422);
    // }

    public function authenticate(Request $request)
    {
        // Validate inputs
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
            'remember' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->filled('remember') && $request->remember == '1';

        // 🔍 Check user status before attempting login
        $user = User::where('email', $request->email)->first();
        if ($user && $user->status == 0) {
            return response()->json([
                'status' => 'error',
                'errors' => ['Your account is inactive. Please contact support.']
            ], 422); // Forbidden
        }

        // Attempt login
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return response()->json([
                'status' => 'success',
                'message' => 'Logged in successfully.',
                'redirect' => route('index')
            ], 200);
        }

        // Invalid credentials
        return response()->json([
            'status' => 'error',
            'errors' => ['Invalid credentials. Please check your email and password.']
        ], 422);
    }

}
