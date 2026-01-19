<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RegisterController extends Controller
{
    public function register()
    {
        return view('signup.signup');
    }

    public function customRegister(Request $request)
    {
        $accountType = $request->input('account_type');

        $rules = [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'required|digits_between:10,15|unique:users,phone_number',
            'password' => 'required|min:6|confirmed',
            'terms' => 'accepted',
            'refer_code' => 'nullable|string'
        ];

        if ($accountType === 'vendor') {
            $rules['business_name'] = 'required|string|max:150';
            $rules['business_type'] = 'required|string|max:150';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $user = new User();
            $user->name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->phone_number = $request->phone_number;
            $user->password = Hash::make($request->password);
            $user->account_type = $accountType;

            if ($accountType === 'vendor') {
                $user->business_name = $request->business_name;
                $user->business_type = $request->business_type;
                $user->role = 2; // Vendor role
            } else {
                $user->role = 1; // User role
            }

            $user->referral_code = $this->generateReferralCode();

            // Referral logic
            if (!empty($request->refer_code)) {
                $referrer = User::where('referral_code', $request->refer_code)->first();

                if ($referrer) {
                    // Check referral match based on role
                    if (
                        ($user->role == 1 && $referrer->role == 1) ||
                        ($user->role == 2 && $referrer->role == 2)
                    ) {
                        $user->referred_by = $referrer->id;
                    } else {
                        DB::rollBack();
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Invalid referral code for this account type.'
                        ], 422);
                    }
                } else {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Referral code does not exist.'
                    ], 422);
                }
            }

            $user->save();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => ucfirst($accountType) . ' account created successfully!'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Something went wrong. Please try again later.',
                'error' => $e->getMessage() // remove this in production
            ], 500);
        }
    }

    /**
     * Generate a unique referral code
     */
    private function generateReferralCode($length = 8)
    {
        do {
            // Example format: "USR-AB12CD34"
            $code = strtoupper(Str::random($length));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

}
