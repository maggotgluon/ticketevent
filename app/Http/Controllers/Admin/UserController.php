<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function promote(User $user)
    {
        $user->update(['is_admin' => true]);
        return back()->with('success', $user->name . ' is now an admin.');
    }

    public function demote(User $user)
    {
        $user->update(['is_admin' => false]);
        return back()->with('success', $user->name . ' is no longer an admin.');
    }
}
