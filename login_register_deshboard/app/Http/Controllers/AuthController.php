<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    private function sign($username): string
    {
        $key = config('app.key'); // uses APP_KEY
        return hash_hmac('sha256', $username, $key);
    }

    private function setAuthCookie($username)
    {
        $value = $username . '|' . $this->sign($username);
        // 60 minutes
        $secure = request()->isSecure();
        return cookie('auth_user', $value, 60, '/', null, $secure, true, false, 'Strict');
    }

    private function getAuthUser(): ?string
    {
        $cookie = request()->cookie('auth_user');
        if (!$cookie) return null;
        $parts = explode('|', $cookie, 2);
        if (count($parts) !== 2) return null;
        [$username, $sig] = $parts;
        $expected = $this->sign($username);
        if (!hash_equals($expected, $sig)) return null;
        return $username;
    }

    public function showRegister()
    {
        if ($this->getAuthUser()) return redirect()->route('dashboard');
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|min:3|max:20|unique:users,username|regex:/^[A-Za-z0-9_]+$/',
            'password' => 'required|string|min:4|confirmed',
        ]);

        DB::table('users')->insert([
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('login')->with('success', 'Registration successful. Please login.');
    }

    public function showLogin()
    {
        if ($this->getAuthUser()) return redirect()->route('dashboard');
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = DB::table('users')->where('username', $request->username)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            return redirect()->route('dashboard')
                ->withCookie($this->setAuthCookie($user->username));
        }

        return back()->withErrors(['Invalid credentials'])->withInput();
    }

    public function logout()
    {
        // forget cookie
        $forget = cookie()->forget('auth_user');
        return redirect()->route('login')->withCookie($forget);
    }
}
