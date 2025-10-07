<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // সব ইউজার দেখাবে
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('backend.user.index', compact('users'));
    }

    // নতুন ইউজার ফর্ম
    public function create()
    {
        return view('backend.user.create');
    }

    // ইউজার সেভ
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'user_type' => 'required|in:student,instructor,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'user_type' => $request->user_type,
        ]);

        return redirect()->route('user.index')->with('success', 'User created successfully.');
    }

    // ইউজার দেখাবে
    public function show(User $user)
    {
        return view('backend.user.show', compact('user'));
    }

    // এডিট ফর্ম
    public function edit(User $user)
    {
        return view('backend.user.edit', compact('user'));
    }

    // ইউজার আপডেট
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'user_type' => 'required|in:student,instructor,admin',
        ]);

        $data = $request->only(['name', 'email', 'phone', 'address', 'user_type']);

        // যদি নতুন পাসওয়ার্ড দেওয়া হয়
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'min:6|confirmed'
            ]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('user.index')->with('success', 'User updated successfully.');
    }

    // ইউজার ডিলিট
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User deleted successfully.');
    }
}
