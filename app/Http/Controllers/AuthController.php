<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AuthController extends Controller
{
    public function loginPage()
    {
        return view('login.index', ['title' => 'Login']);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'phone' => ['required', 'digits_between:10,15'],
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            // dd($role);

            if ($role == 'admin') {
                return redirect()->intended('/dashboard');
            } elseif ($role == 'user') {
                return redirect()->intended('/user');
            } elseif ($role == 'donatur') {
                return redirect()->intended('/dashboard');
            } else {
                return redirect()->intended('/sr');
            }
            // return redirect()->intended("/user");
        }

        // return back()->withErrors([
        //  'phone' => 'The provided credentials do not match our records.',
        // ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    //melakukan registrasi user
    public function signUpPage()
    {
        return view('register.index', ['title' => 'Sign Up']);
    }
        public function signUp(Request $request)
    {
        // Pastikan array $messages didefinisikan DI SINI, sebelum $request->validate()
        $messages = [
            'phone.regex' => 'Nomor telepon harus dimulai dengan "62".',
        ];

        // Pastikan Anda meneruskan $messages sebagai argumen kedua ke validate()
        $validated = $request->validate([
            'role' => 'required|in:user,admin,sr,donatur',
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
            'phone' => ['required', 'string', 'regex:/^62[0-9]{9,12}$/', 'unique:users'], // Pastikan regex sudah benar
        ], $messages); // <-- PASTIKAN $messages ADA DI SINI

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('login')->with('success', 'User created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('dashboard.user.update', ['user' => $user]);
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id, User $user)
    {
        //
        return view('users.edit', compact('user'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,',
            'password' => 'required|string|min:8|confirmed',
            'password_confirmation' => 'required',
            'phone' => ['required', 'string', 'regex:/^[0-9]{10,15}$/'] . $user->id,
            'role' => 'user','sr','admin','donatur',
        ]);
        $validated['role'] = 'admin';

        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $validated['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect('/admin/user');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->delete();

        return redirect('/');
    }
}