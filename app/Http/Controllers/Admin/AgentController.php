<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AgentController extends Controller
{
    public function index()
    {
        // Only agents created by current admin/vendor
        $agents = User::where('role', 3)
            // ->where('created_by', Auth::id())
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.agent.index', compact('agents'));
    }

    public function create()
    {
        return view('admin.agent.create');
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $validatedData = $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required',
                'password' => 'required|min:6',
            ]);

            $user = new User();
            $user->name = $request->first_name;
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->phone_number = $request->phone;
            $user->password = Hash::make($request->password);
            $user->role = 3; // Agent role
            $user->created_by = Auth::id(); // admin/vendor id
            $user->account_type = 'agent';
            $user->save();

            DB::commit();
            return redirect('admin/agents')->with('success', 'Agent added successfully');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    public function edit($id)
    {
        $agent = User::where('role', 3)->where('id', $id)->firstOrFail();
        return view('admin.agent.edit', compact('agent'));
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $agent = User::where('role', 3)->where('id', $id)->firstOrFail();

            $validatedData = $request->validate([
                'first_name' => 'required',
                'last_name' => 'required',
                'email' => 'required|email|unique:users,email,' . $id,
                'phone' => 'required',
            ]);

            $agent->name = $request->first_name;
            $agent->last_name = $request->last_name;
            $agent->email = $request->email;
            $agent->phone_number = $request->phone;
            if ($request->password) {
                $agent->password = Hash::make($request->password);
            }
            $agent->save();

            DB::commit();
            return redirect('admin/agents')->with('success', 'Agent updated successfully');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    public function updateStatus($status, $id)
    {
        $agent = User::where('role', 3)->where('id', $id)->firstOrFail();
        $agent->status = $status;
        $agent->save();
        return redirect()->back()->with('success', 'Agent status updated successfully');
    }
}

