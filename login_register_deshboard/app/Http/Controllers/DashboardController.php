<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    private function sign($username): string
    {
        $key = config('app.key');
        return hash_hmac('sha256', $username, $key);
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

    public function index()
    {
        $user = $this->getAuthUser();
        if (!$user) {
            return redirect()->route('login');
        }
        return view('dashboard', ['username' => $user]);
    }
}
