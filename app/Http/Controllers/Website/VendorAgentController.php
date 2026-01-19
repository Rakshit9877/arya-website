<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class VendorAgentController extends Controller
{
    public function index()
    {
        // Only agents created by current vendor
        $agents = User::where('role', 3)
            ->where('created_by', Auth::id())
            ->orderBy('id', 'desc')
            ->get();

        return view('vendor.agents.index', compact('agents'));
    }

    public function create()
    {
        return view('vendor.agents.create');
    }

    public function store(Request $request)
    {
        try {
            DB::beginTransaction();

            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|string|max:50',
                'password' => 'required|min:6',
            ]);

            $user = new User();
            $user->name = $request->first_name; // existing schema uses name
            $user->last_name = $request->last_name;
            $user->email = $request->email;
            $user->phone_number = $request->phone;
            $user->password = Hash::make($request->password);
            $user->role = 3; // agent role
            $user->account_type = 'agent';
            $user->created_by = Auth::id(); // vendor id
            $user->save();

            DB::commit();
            return redirect()->route('vendor.agents.index')->with('message', 'Agent added successfully');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', $th->getMessage());
        }
    }

    public function edit($id)
    {
        $agent = User::where('role', 3)
            ->where('created_by', Auth::id()) // ensure vendor only edits own agents
            ->where('id', $id)
            ->firstOrFail();

        return view('vendor.agents.edit', compact('agent'));
    }

    public function update(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $agent = User::where('role', 3)
                ->where('created_by', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

            $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
                'phone' => 'required|string|max:50',
                'password' => 'nullable|min:6',
            ]);

            $agent->name = $request->first_name;
            $agent->last_name = $request->last_name;
            $agent->email = $request->email;
            $agent->phone_number = $request->phone;

            if ($request->filled('password')) {
                $agent->password = Hash::make($request->password);
            }

            $agent->save();

            DB::commit();
            return redirect()->route('vendor.agents.index')->with('message', 'Agent updated successfully');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', $th->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $agent = User::where('role', 3)
                ->where('created_by', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

            $agent->delete(); // hard delete; change to soft delete if using SoftDeletes
            return redirect()->route('vendor.agents.index')->with('success', 'Agent deleted successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $agent = User::where('role', 3)
                ->where('created_by', Auth::id())
                ->where('id', $id)
                ->firstOrFail();

            // Toggle or set status via posted value (we accept 'status' or toggle)
            if ($request->has('status')) {
                $agent->status = (int) $request->status;
            } else {
                $agent->status = $agent->status == 1 ? 0 : 1;
            }
            $agent->save();

            return redirect()->route('vendor.agents.index')->with('success', 'Agent status updated successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', $th->getMessage());
        }
    }
}
