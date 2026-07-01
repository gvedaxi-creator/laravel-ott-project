<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;


class UserController extends Controller
{
    // Show all users
    public function index()
    {
        $users = User::where('email', '!=', 'admin@auraplay.com')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    // Show single user details
    public function show($id)
    {
        $user = User::with(['reviews', 'subscriptions'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }

    // Block / Unblock user
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return back()->with('success', 'User status updated');
    }
}
