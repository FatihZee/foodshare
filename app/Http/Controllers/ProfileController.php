<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class ProfileController extends Controller
{

    public function backFromProfile()
    { 
        $role = Auth::user()->role;
        if ($role == 'admin') {
            return redirect()->intended('/admin/dashboard');
        } elseif ($role == 'user') {
            return redirect()->intended('/user');
        } elseif ($role == 'donatur') {
            return redirect()->intended('/donatur/dashboard');
        } else {
            return redirect()->intended('/sr');
        }
    }
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
         $messages = [
            'phone.regex' => 'Nomor telepon harus dimulai dengan "62".',
        ];

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => ['required', 'string', 'regex:/^62[0-9]{9,12}$/', 'unique:users'],
            'password' => 'nullable|string|min:6|confirmed', // password harus dikonfirmasi (input password_confirmation)
        ], $messages);

        $user = Auth::user();

        // Update data dasar
        $user->name = $request->name;
        if ($request->email) {
            $user->email = $request->email;
        }
        if ($request->phone) {
            $user->phone = $request->phone;
        }
        // Jika password diisi, hash dan update
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        /** @var \App\Models\User $user **/
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }
}
