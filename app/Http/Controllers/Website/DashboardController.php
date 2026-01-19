<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    // Profile Page
    public function profile()
    {
        $user = Auth::user(); // get logged in user
        return view('profile.profile', compact('user'));
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('message', 'Logged out successfully.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        if ($user->role == 1) {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone_number' => 'nullable|string|max:20',
                'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);
        } else {
            $validator = Validator::make($request->all(), [
                'first_name' => 'required|string|max:255',
                // 'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $user->id,
                'phone_number' => 'nullable|string|max:20',
                // 'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            ]);
        }

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // ✅ Auto-generate referral code if not already present
            if (empty($user->referral_code)) {
                $user->referral_code = $this->generateReferralCode();
            }

            $user->name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->phone_number = $request->phone_number;
            $user->dob = $request->dob;
            $user->pan_number = $request->pan_number;
            $user->aadhar_number = $request->aadhar_number;
            $user->address_line_1 = $request->address_line_1;
            $user->city = $request->city;
            $user->state = $request->state;
            $user->zip_code = $request->zip_code;
            $user->bank_account = $request->bank_account;
            $user->ifsc = $request->ifsc;

            if ($user->role == 2) {
                $user->gst_number = $request->gst_number;
                $user->business_license = $request->business_license;
                $user->fssai_number = $request->fssai_number;
            }

            $destinationPath = 'uploads/profile';

            if ($request->hasFile('profile_image')) {
                $destination = public_path($destinationPath);
                if (!is_dir($destination)) {
                    mkdir($destination, 0777, true);
                }

                $image = $request->file('profile_image');
                $filename = time() . '_' . $image->getClientOriginalName();
                $image->move($destination, $filename);

                $user->image = $destinationPath . '/' . $filename;
            }

            if ($request->hasFile('pan_file')) {
                $destination = public_path($destinationPath);
                if (!is_dir($destination)) {
                    mkdir($destination, 0777, true);
                }

                $pan_file = $request->file('pan_file');
                $filename = time() . '_' . $pan_file->getClientOriginalName();
                $pan_file->move($destination, $filename);

                $user->pan_file = $destinationPath . '/' . $filename;
            }

            if ($request->hasFile('aadhar_file')) {
                $destination = public_path($destinationPath);
                if (!is_dir($destination)) {
                    mkdir($destination, 0777, true);
                }

                $aadhar_file = $request->file('aadhar_file');
                $filename = time() . '_' . $aadhar_file->getClientOriginalName();
                $aadhar_file->move($destination, $filename);

                $user->aadhar_file = $destinationPath . '/' . $filename;
            }

            if ($request->hasFile('bank_statement')) {
                $destination = public_path($destinationPath);
                if (!is_dir($destination)) {
                    mkdir($destination, 0777, true);
                }

                $bank_statement = $request->file('bank_statement');
                $filename = time() . '_' . $bank_statement->getClientOriginalName();
                $bank_statement->move($destination, $filename);

                $user->bank_statement = $destinationPath . '/' . $filename;
            }

            $user->save();

            return redirect()->route('profile')->with('message', 'Profile updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    /**
     * Generate a unique referral code
     */
    private function generateReferralCode($length = 8)
    {
        do {
            $code = strtoupper(Str::random($length)); // e.g. "AB12CD34"
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }




}
