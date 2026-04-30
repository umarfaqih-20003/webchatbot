<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        \Log::info('Login attempt', ['email' => $credentials['email']]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            \Log::info('Login success', ['user' => $user->email, 'role' => $user->role, 'status' => $user->status]);
            


            // Removed status rejection check as per new requirements

            $request->session()->regenerate();

            if ($user->role === 'admin') {
                if (!str_ends_with($user->email, '@telkomsel.ac.id')) {
                    Auth::logout();
                    return back()->with('error', 'Admin harus menggunakan domain @telkomsel.ac.id.');
                }
                return redirect()->intended('/admin');
            }

            return redirect()->intended('/home');
        }

        \Log::warning('Login failed', ['email' => $credentials['email']]);

        $userExists = User::where('email', $credentials['email'])->first();
        if ($userExists) {
             \Log::warning('User exists but verification failed', [
                 'db_hash' => $userExists->password,
                 'input_pass' => $credentials['password'],
                 'check' => \Hash::check($credentials['password'], $userExists->password)
             ]);
        } else {
             \Log::warning('User does not exist in DB');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pengguna',
            'status' => 'aktif',
            'password_reset_approved' => true,
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    public function showForgotPassword()
    {
        return view('forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
        ]);
        
        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->update([
                'temp_password' => Hash::make($request->password),
                'password_reset_approved' => false,
                'status' => 'pending'
            ]);
            return back()->with('success', 'Permintaan reset password telah dikirim ke admin.');
        }

        return back()->with('error', 'Email tidak ditemukan.');
    }

    public function guestLogin()
    {
        $guest = User::firstOrCreate(
            ['email' => 'guest@trooby.id'],
            [
                'name' => 'Guest',
                'password' => Hash::make(\Illuminate\Support\Str::random(24)),
                'role' => 'guest',
                'status' => 'aktif',
                'password_reset_approved' => true,
            ]
        );

        Auth::login($guest);

        return redirect()->intended('/home');
    }
}
