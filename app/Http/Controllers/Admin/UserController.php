<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::where('role', 'user')->latest()->get()
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:user,admin'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => true
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully');
    }

    public function edit(User $user)
    {
        $plans = \App\Models\SubscriptionPlan::where('is_active', true)->get();
        return view('admin.users.edit', compact('user', 'plans'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'is_active' => 'required|boolean',
            'password' => 'nullable|string|min:8',
            'plan_id' => 'nullable|exists:subscription_plans,id'
        ]);

        $data = $request->only('name', 'email', 'is_active');
        
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Handle Plan Assignment
        if ($request->has('plan_id')) {
            if ($request->plan_id) {
                $plan = \App\Models\SubscriptionPlan::find($request->plan_id);
                $duration = $plan->duration === 'yearly' ? 365 : 30;
                
                \App\Models\Subscription::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'plan_id' => $plan->id,
                        'start_date' => now(),
                        'end_date' => now()->addDays($duration),
                        'status' => 'active'
                    ]
                );
            } else {
                // If "No Plan" selected, we could deactivate the subscription
                $user->subscription()->update(['status' => 'expired']);
            }
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully');
    }

    public function destroy(User $user)
    {
        if ($user->id == auth()->id()) {
            return back()->with('error', 'You cannot delete yourself.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully');
    }

    public function loginAs(User $user)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }

        // Store original admin ID in session
        session(['impersonator_id' => auth()->id()]);

        // Login as the user
        auth()->login($user);

        return redirect()->route('user.dashboard')->with('success', 'You are now logged in as ' . $user->email);
    }

    public function backToAdmin()
    {
        if (!session()->has('impersonator_id')) {
            abort(403);
        }

        $admin = User::findOrFail(session('impersonator_id'));
        session()->forget('impersonator_id');

        auth()->login($admin);

        return redirect()->route('admin.users.index')->with('success', 'Switched back to Admin successfully');
    }
}
