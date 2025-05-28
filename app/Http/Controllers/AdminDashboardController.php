<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('dashboard');
    }

    public function listUser()
    {
        $users = User::all();
        return view('userList.user', compact('users'));
    }

    public function filter(Request $request)
    {
        $role = $request->query('role');

        $users = User::where('role', $role)->get();

        // Kembalikan view partial atau JSON
        return response()->json([
            'html' => view('partials.user_table_rows', compact('users'))->render()
        ]);
    }
}
