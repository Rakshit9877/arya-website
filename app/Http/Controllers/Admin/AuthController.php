<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Instantiate a new LoginRegisterController instance.
     */
    public function __construct()
    {
        $this->middleware('guest')->except([
            'logout',
            'dashboard'
        ]);
    }

    /**
     * Display a login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function dashboard()
    {
        $usersCount = User::where('role', 1)->count();
        $vendorCount = User::where('role', 2)->count();

        $users = Contact::orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('users', 'usersCount', 'vendorCount'));
    }

    /**
     * Display a login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function login()
    {
        return view('admin.login');
    }

    /**
     * Authenticate the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function postLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $remember_me = $request->has('remember_me') ? true : false;
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect('admin/dashboard');
            // ->withSuccess('You have successfully logged in!');
        }

        return back()->with([
            'error' => 'Your provided credentials do not match in our records.',
        ])->onlyInput('email');
    }

}
