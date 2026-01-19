<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function profile()
    {
        return view('admin.profile.profile');
    }

    public function updateProfile(Request $request)
    {
        $admin = User::find(Auth::id());
        $admin->name = $request->name;
        $admin->country_code = $request->country_code;
        $admin->phone_number = $request->phone_number;

        $destinationPath = 'uploads';
        $oldImage = $admin->image; // Value is not URL but directory file path
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '' . $image->getClientOriginalName();
            $image->move(public_path($destinationPath), $filename);
            $admin->image = $destinationPath . '/' . $filename;

            if (file_exists($oldImage)) {
                unlink($oldImage);
            }
        }
        $admin->save();
        return redirect()->back()
            ->with('success', 'Profile details updated successfully');
    }

    // change password

    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        #Match The Old Password
        if (!Hash::check($request->old_password, auth()->user()->password)) {
            return back()->with("error", "Old Password Doesn't match!");
        }

        #Update the new Password
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);
        return back()->with("success", "Password changed successfully!");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login');
    }
}
